<?php

class TransactionController
{
    private Transaction $model;

    public function __construct()
    {
        $this->model = new Transaction();
    }

    public function index(): void
    {
        $status = trim($_GET['status'] ?? '');
        $search = trim($_GET['search'] ?? '');

        renderView('transactions/index', [
            'pageTitle'    => 'Transaksi Peminjaman',
            'transactions' => $this->model->all($status, $search),
            'status'       => $status,
            'search'       => $search,
        ]);
    }

    public function create(): void
    {
        $productModel = new Product();
        renderView('transactions/create', [
            'pageTitle' => 'Buat Transaksi Sewa Baru',
            'products'  => $productModel->getAvailable(),
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            setFlash('danger', 'Permintaan tidak valid.');
            redirect(url('transactions'));
        }

        try {
            $productIds = $_POST['product_id'] ?? [];
            $quantities = $_POST['quantity'] ?? [];
            $items = [];
            foreach ($productIds as $idx => $pid) {
                $items[] = [
                    'product_id' => (int)$pid,
                    'quantity'   => (int)($quantities[$idx] ?? 1),
                ];
            }

            $user = Auth::user();
            $trxId = $this->model->create([
                'customer_name'    => trim($_POST['customer_name'] ?? ''),
                'customer_phone'   => trim($_POST['customer_phone'] ?? ''),
                'customer_id_card' => trim($_POST['customer_id_card'] ?? ''),
                'borrow_date'      => $_POST['borrow_date'] ?? date('Y-m-d'),
                'due_date'         => $_POST['due_date'] ?? date('Y-m-d', strtotime('+1 day')),
                'notes'            => trim($_POST['notes'] ?? ''),
                'created_by'       => $user['id'],
            ], $items);

            setFlash('success', 'Transaksi peminjaman berhasil dibuat.');
            redirect(url('transactions', ['action' => 'detail', 'id' => $trxId]));
        } catch (Throwable $e) {
            setFlash('danger', 'Gagal membuat transaksi: ' . $e->getMessage());
            redirect(url('transactions', ['action' => 'create']));
        }
    }

    public function detail(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $trx = $this->model->findWithItems($id);
        if (!$trx) {
            setFlash('danger', 'Transaksi tidak ditemukan.');
            redirect(url('transactions'));
        }

        renderView('transactions/detail', [
            'pageTitle' => 'Detail Transaksi ' . $trx['invoice_code'],
            'trx'       => $trx,
        ]);
    }

    public function returnProcess(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            setFlash('danger', 'Permintaan tidak valid.');
            redirect(url('transactions', ['action' => 'detail', 'id' => $id]));
        }

        try {
            $returnDate = $_POST['return_date'] ?? date('Y-m-d');
            $itemConditions = $_POST['item_condition'] ?? [];
            $lateFeePerDay = (float)($_POST['late_fee_per_day'] ?? DEFAULT_LATE_FEE_PER_DAY);
            $damageFine = (float)($_POST['damage_fine_amount'] ?? 0);
            $damageNotes = trim($_POST['damage_notes'] ?? '');

            $this->model->processReturn($id, $returnDate, $itemConditions, $lateFeePerDay, $damageFine, $damageNotes);
            setFlash('success', 'Pengembalian alat berhasil diproses.');
        } catch (Throwable $e) {
            setFlash('danger', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }

        redirect(url('transactions', ['action' => 'detail', 'id' => $id]));
    }
}
