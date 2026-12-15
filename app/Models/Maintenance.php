<?php

class Maintenance
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function all(string $status = ''): array
    {
        $sql = 'SELECT m.*, p.code AS product_code, p.name AS product_name, u.name AS staff_name
                FROM maintenances m
                JOIN products p ON p.id = m.product_id
                LEFT JOIN users u ON u.id = m.created_by
                WHERE 1=1';
        $params = [];

        if ($status !== '') {
            $sql .= ' AND m.status = :status';
            $params['status'] = $status;
        }

        $sql .= ' ORDER BY m.id DESC';
        return $this->db->fetchAll($sql, $params);
    }

    public function create(array $data): void
    {
        $this->db->beginTransaction();
        try {
            $productId = (int)$data['product_id'];
            $qty = (int)$data['quantity'];

            $product = $this->db->fetch('SELECT * FROM products WHERE id = :id FOR UPDATE', ['id' => $productId]);
            if (!$product || (int)$product['stock_available'] < $qty) {
                throw new RuntimeException('Stok tersedia tidak mencukupi untuk dimasukkan ke maintenance.');
            }

            $this->db->execute(
                'UPDATE products SET stock_available = stock_available - :qty, condition_status = "Perlu Maintenance" WHERE id = :id',
                ['qty' => $qty, 'id' => $productId]
            );

            $this->db->execute(
                'INSERT INTO maintenances (product_id, quantity, issue_description, maintenance_date, cost, status, notes, created_by)
                 VALUES (:product_id, :quantity, :issue_description, :maintenance_date, :cost, "Dalam Perbaikan", :notes, :created_by)',
                [
                    'product_id'        => $productId,
                    'quantity'          => $qty,
                    'issue_description' => $data['issue_description'],
                    'maintenance_date'  => $data['maintenance_date'],
                    'cost'              => (float)$data['cost'],
                    'notes'             => $data['notes'] ?? '',
                    'created_by'        => $data['created_by'],
                ]
            );

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function markCompleted(int $id, float $cost, string $notes): void
    {
        $this->db->beginTransaction();
        try {
            $m = $this->db->fetch('SELECT * FROM maintenances WHERE id = :id FOR UPDATE', ['id' => $id]);
            if (!$m || $m['status'] === 'Selesai') {
                throw new RuntimeException('Data maintenance tidak ditemukan atau sudah selesai.');
            }

            $this->db->execute(
                "UPDATE maintenances
                 SET status = 'Selesai', completed_date = CURDATE(), cost = :cost, notes = :notes
                 WHERE id = :id",
                ['cost' => $cost, 'notes' => $notes, 'id' => $id]
            );

            $this->db->execute(
                "UPDATE products
                 SET stock_available = LEAST(stock_total, stock_available + :qty),
                     condition_status = 'Baik'
                 WHERE id = :pid",
                ['qty' => (int)$m['quantity'], 'pid' => (int)$m['product_id']]
            );

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function countActive(): int
    {
        $row = $this->db->fetch("SELECT COUNT(*) AS cnt FROM maintenances WHERE status = 'Dalam Perbaikan'");
        return (int)($row['cnt'] ?? 0);
    }
}
