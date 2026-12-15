<?php

class FineController
{
    private Fine $model;

    public function __construct()
    {
        $this->model = new Fine();
    }

    public function index(): void
    {
        $status = trim($_GET['status'] ?? '');
        $type = trim($_GET['type'] ?? '');
        $trxModel = new Transaction();

        renderView('fines/index', [
            'pageTitle'    => 'Denda Telat & Barang Rusak',
            'fines'        => $this->model->all($status, $type),
            'summary'      => $this->model->getSummary(),
            'transactions' => $trxModel->all(),
            'status'       => $status,
            'type'         => $type,
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            setFlash('danger', 'Permintaan tidak valid.');
            redirect(url('fines'));
        }

        try {
            $this->model->create([
                'transaction_id' => (int)($_POST['transaction_id'] ?? 0),
                'fine_type'      => $_POST['fine_type'] ?? 'Lainnya',
                'amount'         => (float)($_POST['amount'] ?? 0),
                'description'    => trim($_POST['description'] ?? ''),
            ]);
            setFlash('success', 'Catatan denda berhasil ditambahkan.');
        } catch (Throwable $e) {
            setFlash('danger', 'Gagal menambahkan denda: ' . $e->getMessage());
        }
        redirect(url('fines'));
    }

    public function markPaid(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($this->model->markPaid($id)) {
            setFlash('success', 'Denda berhasil ditandai Lunas.');
        } else {
            setFlash('danger', 'Gagal memperbarui status denda.');
        }
        redirect(url('fines'));
    }
}
