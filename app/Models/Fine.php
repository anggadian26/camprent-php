<?php

class Fine
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function all(string $paymentStatus = '', string $fineType = ''): array
    {
        $sql = 'SELECT f.*, t.invoice_code, t.customer_name, t.customer_phone
                FROM fines f
                JOIN transactions t ON t.id = f.transaction_id
                WHERE 1=1';
        $params = [];

        if ($paymentStatus !== '') {
            $sql .= ' AND f.payment_status = :status';
            $params['status'] = $paymentStatus;
        }
        if ($fineType !== '') {
            $sql .= ' AND f.fine_type = :type';
            $params['type'] = $fineType;
        }

        $sql .= ' ORDER BY f.id DESC';
        return $this->db->fetchAll($sql, $params);
    }

    public function create(array $data): bool
    {
        return $this->db->execute(
            'INSERT INTO fines (transaction_id, fine_type, amount, description, payment_status)
             VALUES (:transaction_id, :fine_type, :amount, :description, :payment_status)',
            [
                'transaction_id' => (int)$data['transaction_id'],
                'fine_type'      => $data['fine_type'],
                'amount'         => (float)$data['amount'],
                'description'    => $data['description'],
                'payment_status' => 'Belum Lunas',
            ]
        );
    }

    public function markPaid(int $id): bool
    {
        return $this->db->execute(
            "UPDATE fines SET payment_status = 'Lunas', paid_at = NOW() WHERE id = :id",
            ['id' => $id]
        );
    }

    public function getSummary(): array
    {
        return $this->db->fetch(
            "SELECT
                COALESCE(SUM(CASE WHEN payment_status = 'Belum Lunas' THEN amount ELSE 0 END), 0) AS unpaid_total,
                COALESCE(SUM(CASE WHEN payment_status = 'Lunas' THEN amount ELSE 0 END), 0) AS paid_total,
                SUM(CASE WHEN payment_status = 'Belum Lunas' THEN 1 ELSE 0 END) AS unpaid_count
             FROM fines"
        ) ?? ['unpaid_total' => 0, 'paid_total' => 0, 'unpaid_count' => 0];
    }
}
