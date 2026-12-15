<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form method="GET" action="index.php" class="d-flex flex-wrap gap-2">
            <input type="hidden" name="page" value="transactions">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari invoice / penyewa..." value="<?= e($search) ?>" style="width: 220px;">
            <select name="status" class="form-select form-select-sm" style="width: 160px;">
                <option value="">Semua Status</option>
                <?php foreach (['Dipinjam', 'Terlambat', 'Selesai'] as $st): ?>
                    <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-search"></i> Filter</button>
        </form>
        <a href="<?= url('transactions', ['action' => 'create']) ?>" class="btn btn-sm btn-success">
            <i class="bi bi-plus-lg me-1"></i> Buat Transaksi Sewa
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Penyewa</th>
                    <th>Tgl Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Total Sewa</th>
                    <th>Denda</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data transaksi.</td></tr>
                <?php else: ?>
                    <?php foreach ($transactions as $t): ?>
                        <?php
                            $badge = match($t['status']) {
                                'Selesai'   => 'success',
                                'Terlambat' => 'danger',
                                default     => 'primary',
                            };
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= e($t['invoice_code']) ?></td>
                            <td>
                                <div><?= e($t['customer_name']) ?></div>
                                <small class="text-muted"><?= e($t['customer_phone']) ?></small>
                            </td>
                            <td><?= formatDate($t['borrow_date']) ?></td>
                            <td><?= formatDate($t['due_date']) ?></td>
                            <td><?= rupiah($t['total_rental_fee']) ?></td>
                            <td><?= $t['total_fines'] > 0 ? '<span class="text-danger fw-semibold">' . rupiah($t['total_fines']) . '</span>' : '-' ?></td>
                            <td><span class="badge bg-<?= $badge ?>"><?= e($t['status']) ?></span></td>
                            <td class="text-end">
                                <a href="<?= url('transactions', ['action' => 'detail', 'id' => $t['id']]) ?>" class="btn btn-sm btn-outline-primary">
                                    Detail / Kembali
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
