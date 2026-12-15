<?php

class MaintenanceController
{
    private Maintenance $model;

    public function __construct()
    {
        $this->model = new Maintenance();
    }

    public function index(): void
    {
        $status = trim($_GET['status'] ?? '');
        $productModel = new Product();

        renderView('maintenance/index', [
            'pageTitle'    => 'Maintenance Alat Camping',
            'maintenances' => $this->model->all($status),
            'products'     => $productModel->getAvailable(),
            'status'       => $status,
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            setFlash('danger', 'Permintaan tidak valid.');
            redirect(url('maintenance'));
        }

        try {
            $user = Auth::user();
            $this->model->create([
                'product_id'        => (int)($_POST['product_id'] ?? 0),
                'quantity'          => (int)($_POST['quantity'] ?? 1),
                'issue_description' => trim($_POST['issue_description'] ?? ''),
                'maintenance_date'  => $_POST['maintenance_date'] ?? date('Y-m-d'),
                'cost'              => (float)($_POST['cost'] ?? 0),
                'notes'             => trim($_POST['notes'] ?? ''),
                'created_by'        => $user['id'],
            ]);
            setFlash('success', 'Alat camping berhasil dimasukkan ke daftar maintenance.');
        } catch (Throwable $e) {
            setFlash('danger', 'Gagal mencatat maintenance: ' . $e->getMessage());
        }
        redirect(url('maintenance'));
    }

    public function complete(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            setFlash('danger', 'Permintaan tidak valid.');
            redirect(url('maintenance'));
        }

        try {
            $cost = (float)($_POST['cost'] ?? 0);
            $notes = trim($_POST['notes'] ?? '');
            $this->model->markCompleted($id, $cost, $notes);
            setFlash('success', 'Maintenance selesai. Stok dan kondisi alat telah dipulihkan.');
        } catch (Throwable $e) {
            setFlash('danger', 'Gagal menyelesaikan maintenance: ' . $e->getMessage());
        }
        redirect(url('maintenance'));
    }
}
