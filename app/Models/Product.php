<?php

class Product
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function all(string $search = '', string $category = ''): array
    {
        $sql = 'SELECT * FROM products WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (name LIKE :search OR code LIKE :search_code)';
            $params['search'] = '%' . $search . '%';
            $params['search_code'] = '%' . $search . '%';
        }

        if ($category !== '') {
            $sql .= ' AND category = :category';
            $params['category'] = $category;
        }

        $sql .= ' ORDER BY id DESC';
        return $this->db->fetchAll($sql, $params);
    }

    public function getAvailable(): array
    {
        return $this->db->fetchAll(
            'SELECT * FROM products WHERE stock_available > 0 ORDER BY name ASC'
        );
    }

    public function getCategories(): array
    {
        $rows = $this->db->fetchAll('SELECT DISTINCT category FROM products ORDER BY category ASC');
        return array_column($rows, 'category');
    }

    public function find(int $id): ?array
    {
        return $this->db->fetch('SELECT * FROM products WHERE id = :id', ['id' => $id]);
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO products (code, name, category, stock_total, stock_available, daily_price, condition_status, description)
                VALUES (:code, :name, :category, :stock_total, :stock_available, :daily_price, :condition_status, :description)';
        return $this->db->execute($sql, [
            'code'             => $data['code'],
            'name'             => $data['name'],
            'category'         => $data['category'],
            'stock_total'      => (int)$data['stock_total'],
            'stock_available'  => (int)$data['stock_available'],
            'daily_price'      => (float)$data['daily_price'],
            'condition_status' => $data['condition_status'],
            'description'      => $data['description'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE products
                SET code = :code,
                    name = :name,
                    category = :category,
                    stock_total = :stock_total,
                    stock_available = :stock_available,
                    daily_price = :daily_price,
                    condition_status = :condition_status,
                    description = :description
                WHERE id = :id';
        return $this->db->execute($sql, [
            'id'               => $id,
            'code'             => $data['code'],
            'name'             => $data['name'],
            'category'         => $data['category'],
            'stock_total'      => (int)$data['stock_total'],
            'stock_available'  => (int)$data['stock_available'],
            'daily_price'      => (float)$data['daily_price'],
            'condition_status' => $data['condition_status'],
            'description'      => $data['description'],
        ]);
    }

    public function delete(int $id): bool
    {
        return $this->db->execute('DELETE FROM products WHERE id = :id', ['id' => $id]);
    }

    public function countStats(): array
    {
        return $this->db->fetch(
            'SELECT COUNT(*) AS total_products,
                    COALESCE(SUM(stock_total), 0) AS total_units,
                    COALESCE(SUM(stock_available), 0) AS available_units
             FROM products'
        ) ?? ['total_products' => 0, 'total_units' => 0, 'available_units' => 0];
    }
}
