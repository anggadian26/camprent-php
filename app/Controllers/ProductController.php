<?php

class ProductController
{
    private Product $model;

    public function __construct()
    {
        $this->model = new Product();
    }

    public function index(): void
    {
        $search = trim($_GET['search'] ?? '');
        $category = trim($_GET['category'] ?? '');

        renderView('products/index', [
            'pageTitle'  => 'Daftar Produk Camping',
            'products'   => $this->model->all($search, $category),
            'categories' => $this->model->getCategories(),
            'search'     => $search,
            'category'   => $category,
        ]);
    }

    public function create(): void
    {
        renderView('products/form', [
            'pageTitle' => 'Tambah Produk Camping',
            'product'   => null,
            'actionUrl' => url('products', ['action' => 'store']),
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            setFlash('danger', 'Permintaan tidak valid.');
            redirect(url('products'));
        }

        try {
            $stockTotal = max(0, (int)($_POST['stock_total'] ?? 0));
            $this->model->create([
                'code'             => trim($_POST['code'] ?? ''),
                'name'             => trim($_POST['name'] ?? ''),
                'category'         => trim($_POST['category'] ?? ''),
                'stock_total'      => $stockTotal,
                'stock_available'  => $stockTotal,
                'daily_price'      => (float)($_POST['daily_price'] ?? 0),
                'condition_status' => $_POST['condition_status'] ?? 'Baik',
                'description'      => trim($_POST['description'] ?? ''),
            ]);
            setFlash('success', 'Produk camping berhasil ditambahkan.');
        } catch (Throwable $e) {
            setFlash('danger', 'Gagal menambah produk: ' . $e->getMessage());
        }
        redirect(url('products'));
    }

    public function edit(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $product = $this->model->find($id);
        if (!$product) {
            setFlash('danger', 'Produk tidak ditemukan.');
            redirect(url('products'));
        }

        renderView('products/form', [
            'pageTitle' => 'Edit Produk Camping',
            'product'   => $product,
            'actionUrl' => url('products', ['action' => 'update', 'id' => $id]),
        ]);
    }

    public function update(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            setFlash('danger', 'Permintaan tidak valid.');
            redirect(url('products'));
        }

        try {
            $stockTotal = max(0, (int)($_POST['stock_total'] ?? 0));
            $stockAvailable = min($stockTotal, max(0, (int)($_POST['stock_available'] ?? 0)));

            $this->model->update($id, [
                'code'             => trim($_POST['code'] ?? ''),
                'name'             => trim($_POST['name'] ?? ''),
                'category'         => trim($_POST['category'] ?? ''),
                'stock_total'      => $stockTotal,
                'stock_available'  => $stockAvailable,
                'daily_price'      => (float)($_POST['daily_price'] ?? 0),
                'condition_status' => $_POST['condition_status'] ?? 'Baik',
                'description'      => trim($_POST['description'] ?? ''),
            ]);
            setFlash('success', 'Data produk berhasil diperbarui.');
        } catch (Throwable $e) {
            setFlash('danger', 'Gagal memperbarui produk: ' . $e->getMessage());
        }
        redirect(url('products'));
    }

    public function delete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        try {
            $this->model->delete($id);
            setFlash('success', 'Produk berhasil dihapus.');
        } catch (Throwable $e) {
            setFlash('danger', 'Produk tidak dapat dihapus karena masih terhubung dengan transaksi atau maintenance.');
        }
        redirect(url('products'));
    }
}
