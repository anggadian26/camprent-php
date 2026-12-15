<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="icon-box bg-success bg-opacity-10 text-success me-3">
                    <i class="bi bi-backpack2 fs-4"></i>
                </div>
                <div>
                    <small class="text-muted d-block">Stok Alat Tersedia</small>
                    <h4 class="fw-bold mb-0"><?= (int)$productStats['available_units'] ?> <small class="fs-6 text-muted fw-normal">/ <?= (int)$productStats['total_units'] ?></small></h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="icon-box bg-primary bg-opacity-10 text-primary me-3">
                    <i class="bi bi-receipt fs-4"></i>
                </div>
                <div>
                    <small class="text-muted d-block">Sedang Disewa</small>
                    <h4 class="fw-bold mb-0"><?= (int)$trxStats['active_rentals'] ?> <small class="fs-6 text-danger fw-normal">(<?= (int)$trxStats['late_rentals'] ?> telat)</small></h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="icon-box bg-danger bg-opacity-10 text-danger me-3">
                    <i class="bi bi-exclamation-triangle fs-4"></i>
                </div>
                <div>
                    <small class="text-muted d-block">Denda Belum Lunas</small>
                    <h4 class="fw-bold mb-0"><?= rupiah($fineSummary['unpaid_total']) ?></h4>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="icon-box bg-warning bg-opacity-10 text-warning me-3">
                    <i class="bi bi-tools fs-4"></i>
                </div>
                <div>
                    <small class="text-muted d-block">Dalam Maintenance</small>
                    <h4 class="fw-bold mb-0"><?= (int)$activeMaintenances ?> <small class="fs-6 text-muted fw-normal">kasus</small></h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Transaksi Peminjaman Terbaru</h6>
                <a href="<?= url('transactions', ['action' => 'create']) ?>" class="btn btn-sm btn-success">
                    <i class="bi bi-plus-lg me-1"></i> Transaksi Baru
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice</th>
                            <th>Penyewa</th>
                            <th>Jatuh Tempo</th>
                            <th>Total Sewa</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentTransactions)): ?>
                            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentTransactions as $t): ?>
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
                                    <td><?= formatDate($t['due_date']) ?></td>
                                    <td><?= rupiah($t['total_rental_fee']) ?></td>
                                    <td><span class="badge bg-<?= $badge ?>"><?= e($t['status']) ?></span></td>
                                    <td class="text-end">
                                        <a href="<?= url('transactions', ['action' => 'detail', 'id' => $t['id']]) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Ringkasan Pendapatan</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Biaya Sewa</span>
                    <span class="fw-semibold"><?= rupiah($trxStats['total_revenue']) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Denda Terbayar</span>
                    <span class="fw-semibold text-success"><?= rupiah($fineSummary['paid_total']) ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="fw-bold">Total Masuk</span>
                    <span class="fw-bold text-success fs-5"><?= rupiah($trxStats['total_revenue'] + $fineSummary['paid_total']) ?></span>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Akses Cepat</h6>
                <div class="d-grid gap-2">
                    <a href="<?= url('transactions', ['action' => 'create']) ?>" class="btn btn-outline-success text-start">
                        <i class="bi bi-plus-circle me-2"></i> Catat Peminjaman Baru
                    </a>
                    <a href="<?= url('products', ['action' => 'create']) ?>" class="btn btn-outline-primary text-start">
                        <i class="bi bi-box-seam me-2"></i> Tambah Alat Camping
                    </a>
                    <a href="<?= url('maintenance') ?>" class="btn btn-outline-warning text-dark text-start">
                        <i class="bi bi-wrench me-2"></i> Kelola Maintenance Alat
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
