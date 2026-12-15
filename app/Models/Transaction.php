<?php

class Transaction
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function all(string $status = '', string $search = ''): array
    {
        // Tandai otomatis transaksi yang lewat due_date sebagai Terlambat
        $this->db->execute(
            "UPDATE transactions SET status = 'Terlambat' WHERE status = 'Dipinjam' AND due_date < CURDATE()"
        );

        $sql = 'SELECT t.*, u.name AS staff_name,
                       (SELECT COALESCE(SUM(f.amount), 0) FROM fines f WHERE f.transaction_id = t.id) AS total_fines
                FROM transactions t
                LEFT JOIN users u ON u.id = t.created_by
                WHERE 1=1';
        $params = [];

        if ($status !== '') {
            $sql .= ' AND t.status = :status';
            $params['status'] = $status;
        }
        if ($search !== '') {
            $sql .= ' AND (t.invoice_code LIKE :s1 OR t.customer_name LIKE :s2 OR t.customer_phone LIKE :s3)';
            $params['s1'] = '%' . $search . '%';
            $params['s2'] = '%' . $search . '%';
            $params['s3'] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY t.id DESC';
        return $this->db->fetchAll($sql, $params);
    }

    public function findWithItems(int $id): ?array
    {
        $trx = $this->db->fetch(
            'SELECT t.*, u.name AS staff_name FROM transactions t LEFT JOIN users u ON u.id = t.created_by WHERE t.id = :id',
            ['id' => $id]
        );
        if (!$trx) {
            return null;
        }

        $trx['items'] = $this->db->fetchAll(
            'SELECT ti.*, p.code AS product_code, p.name AS product_name
             FROM transaction_items ti
             JOIN products p ON p.id = ti.product_id
             WHERE ti.transaction_id = :id',
            ['id' => $id]
        );

        $trx['fines'] = $this->db->fetchAll(
            'SELECT * FROM fines WHERE transaction_id = :id ORDER BY id DESC',
            ['id' => $id]
        );

        return $trx;
    }

    public function create(array $header, array $items): int
    {
        $this->db->beginTransaction();
        try {
            $borrow = new DateTime($header['borrow_date']);
            $due = new DateTime($header['due_date']);
            $days = max(1, (int)$borrow->diff($due)->days);

            $totalRentalFee = 0;
            $preparedItems = [];

            foreach ($items as $item) {
                $productId = (int)$item['product_id'];
                $qty = (int)$item['quantity'];
                if ($productId <= 0 || $qty <= 0) {
                    continue;
                }

                $product = $this->db->fetch('SELECT * FROM products WHERE id = :id FOR UPDATE', ['id' => $productId]);
                if (!$product || (int)$product['stock_available'] < $qty) {
                    throw new RuntimeException('Stok tidak mencukupi untuk produk: ' . ($product['name'] ?? 'Unknown'));
                }

                $subtotal = (float)$product['daily_price'] * $qty * $days;
                $totalRentalFee += $subtotal;

                $preparedItems[] = [
                    'product_id'  => $productId,
                    'quantity'    => $qty,
                    'daily_price' => (float)$product['daily_price'],
                    'subtotal'    => $subtotal,
                ];

                $this->db->execute(
                    'UPDATE products SET stock_available = stock_available - :qty WHERE id = :id',
                    ['qty' => $qty, 'id' => $productId]
                );
            }

            if (empty($preparedItems)) {
                throw new RuntimeException('Minimal pilih 1 alat camping untuk disewa.');
            }

            $invoiceCode = 'INV-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));

            $this->db->execute(
                'INSERT INTO transactions (invoice_code, customer_name, customer_phone, customer_id_card, borrow_date, due_date, total_rental_fee, status, notes, created_by)
                 VALUES (:invoice_code, :customer_name, :customer_phone, :customer_id_card, :borrow_date, :due_date, :total_rental_fee, :status, :notes, :created_by)',
                [
                    'invoice_code'     => $invoiceCode,
                    'customer_name'    => $header['customer_name'],
                    'customer_phone'   => $header['customer_phone'],
                    'customer_id_card' => $header['customer_id_card'],
                    'borrow_date'      => $header['borrow_date'],
                    'due_date'         => $header['due_date'],
                    'total_rental_fee' => $totalRentalFee,
                    'status'           => 'Dipinjam',
                    'notes'            => $header['notes'] ?? '',
                    'created_by'       => $header['created_by'],
                ]
            );

            $transactionId = (int)$this->db->lastInsertId();

            foreach ($preparedItems as $pItem) {
                $this->db->execute(
                    'INSERT INTO transaction_items (transaction_id, product_id, quantity, daily_price, subtotal)
                     VALUES (:transaction_id, :product_id, :quantity, :daily_price, :subtotal)',
                    [
                        'transaction_id' => $transactionId,
                        'product_id'     => $pItem['product_id'],
                        'quantity'       => $pItem['quantity'],
                        'daily_price'    => $pItem['daily_price'],
                        'subtotal'       => $pItem['subtotal'],
                    ]
                );
            }

            $this->db->commit();
            return $transactionId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function processReturn(
        int $id,
        string $returnDate,
        array $itemConditions,
        float $lateFeePerDay,
        float $damageFineAmount,
        string $damageNotes
    ): void {
        $this->db->beginTransaction();
        try {
            $trx = $this->findWithItems($id);
            if (!$trx || $trx['status'] === 'Selesai') {
                throw new RuntimeException('Transaksi tidak ditemukan atau sudah selesai.');
            }

            // Hitung keterlambatan hari
            $dueDt = new DateTime($trx['due_date']);
            $retDt = new DateTime($returnDate);
            $lateDays = 0;
            if ($retDt > $dueDt) {
                $lateDays = (int)$dueDt->diff($retDt)->days;
            }

            // Update status transaksi
            $this->db->execute(
                "UPDATE transactions SET return_date = :return_date, status = 'Selesai' WHERE id = :id",
                ['return_date' => $returnDate, 'id' => $id]
            );

            // Kembalikan stok & catat kondisi barang
            foreach ($trx['items'] as $item) {
                $itemId = (int)$item['id'];
                $cond = $itemConditions[$itemId] ?? 'Baik';

                $this->db->execute(
                    'UPDATE transaction_items SET return_condition = :cond WHERE id = :id',
                    ['cond' => $cond, 'id' => $itemId]
                );

                if ($cond !== 'Hilang') {
                    $this->db->execute(
                        'UPDATE products SET stock_available = LEAST(stock_total, stock_available + :qty) WHERE id = :pid',
                        ['qty' => (int)$item['quantity'], 'pid' => (int)$item['product_id']]
                    );
                }

                if ($cond === 'Rusak Ringan' || $cond === 'Rusak Berat') {
                    $this->db->execute(
                        "UPDATE products SET condition_status = 'Perlu Maintenance' WHERE id = :pid",
                        ['pid' => (int)$item['product_id']]
                    );
                }
            }

            // Catat denda telat jika ada
            if ($lateDays > 0 && $lateFeePerDay > 0) {
                $lateAmount = $lateDays * $lateFeePerDay;
                $this->db->execute(
                    "INSERT INTO fines (transaction_id, fine_type, amount, description, payment_status)
                     VALUES (:tid, 'Terlambat', :amount, :desc, 'Belum Lunas')",
                    [
                        'tid'    => $id,
                        'amount' => $lateAmount,
                        'desc'   => "Terlambat {$lateDays} hari x " . rupiah($lateFeePerDay),
                    ]
                );
            }

            // Catat denda barang rusak/hilang jika ada
            if ($damageFineAmount > 0) {
                $this->db->execute(
                    "INSERT INTO fines (transaction_id, fine_type, amount, description, payment_status)
                     VALUES (:tid, 'Barang Rusak', :amount, :desc, 'Belum Lunas')",
                    [
                        'tid'    => $id,
                        'amount' => $damageFineAmount,
                        'desc'   => $damageNotes !== '' ? $damageNotes : 'Denda kerusakan / kehilangan alat camping',
                    ]
                );
            }

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getDashboardStats(): array
    {
        $this->db->execute(
            "UPDATE transactions SET status = 'Terlambat' WHERE status = 'Dipinjam' AND due_date < CURDATE()"
        );

        return $this->db->fetch(
            "SELECT
                SUM(CASE WHEN status IN ('Dipinjam', 'Terlambat') THEN 1 ELSE 0 END) AS active_rentals,
                SUM(CASE WHEN status = 'Terlambat' THEN 1 ELSE 0 END) AS late_rentals,
                COALESCE(SUM(total_rental_fee), 0) AS total_revenue
             FROM transactions"
        ) ?? ['active_rentals' => 0, 'late_rentals' => 0, 'total_revenue' => 0];
    }

    public function getRecent(int $limit = 5): array
    {
        return $this->db->fetchAll(
            'SELECT * FROM transactions ORDER BY id DESC LIMIT :lim',
            ['lim' => $limit]
        );
    }
}
