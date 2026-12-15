<?php
$dueDt = new DateTime($trx['due_date']);
$todayDt = new DateTime(date('Y-m-d'));
$estLateDays = ($trx['status'] !== 'Selesai' && $todayDt > $dueDt) ? (int)$dueDt->diff($todayDt)->days : 0;
?>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 fw-bold"><?= e($trx['invoice_code']) ?></h6>
                    <small class="text-muted">Dibuat oleh: <?= e($trx['staff_name'] ?? '-') ?></small>
                </div>
                <a href="<?= url('transactions') ?>" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Penyewa</small>
                        <strong><?= e($trx['customer_name']) ?></strong><br>
                        <small><?= e($trx['customer_phone']) ?> | KTP/SIM: <?= e($trx['customer_id_card']) ?></small>
                    </div>
                    <div class="col-sm-6 text-sm-end">
                        <small class="text-muted d-block">Periode Sewa</small>
                        <strong><?= formatDate($trx['borrow_date']) ?> s/d <?= formatDate($trx['due_date']) ?></strong><br>
                        <?php if ($trx['return_date']): ?>
                            <small class="text-success">Dikembalikan: <?= formatDate($trx['return_date']) ?></small>
                        <?php endif; ?>
                    </div>
                </div>

                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Alat Camping</th>
                            <th>Qty</th>
                            <th>Harga/Hari</th>
                            <th>Subtotal</th>
                            <th>Kondisi Kembali</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trx['items'] as $item): ?>
                            <tr>
                                <td><?= e($item['product_name']) ?></td>
                                <td><?= (int)$item['quantity'] ?></td>
                                <td><?= rupiah($item['daily_price']) ?></td>
                                <td><?= rupiah($item['subtotal']) ?></td>
                                <td><?= e($item['return_condition'] ?? 'Belum Kembali') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total Biaya Sewa</th>
                            <th colspan="2" class="text-success fs-6"><?= rupiah($trx['total_rental_fee']) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <?php if (!empty($trx['fines'])): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-danger">Riwayat Denda Transaksi Ini</h6>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Jenis</th>
                            <th>Nominal</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trx['fines'] as $f): ?>
                        <tr>
                            <td><?= e($f['fine_type']) ?></td>
                            <td class="fw-semibold text-danger"><?= rupiah($f['amount']) ?></td>
                            <td><?= e($f['description']) ?></td>
                            <td>
                                <span class="badge bg-<?= $f['payment_status'] === 'Lunas' ? 'success' : 'warning text-dark' ?>">
                                    <?= e($f['payment_status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-5">
        <?php if ($trx['status'] !== 'Selesai'): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-success text-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-arrow-return-left me-1"></i> Proses Pengembalian Alat</h6>
            </div>
            <div class="card-body">
                <?php if ($estLateDays > 0): ?>
                    <div class="alert alert-danger small">
                        <i class="bi bi-clock-history me-1"></i>
                        Terlambat <strong><?= $estLateDays ?> hari</strong> dari jatuh tempo (<?= formatDate($trx['due_date']) ?>).
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= url('transactions', ['action' => 'returnProcess', 'id' => $trx['id']]) ?>">
                    <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Tanggal Pengembalian</label>
                        <input type="date" name="return_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Kondisi Barang Saat Kembali</label>
                        <?php foreach ($trx['items'] as $item): ?>
                            <div class="border rounded p-2 mb-2 bg-light">
                                <small class="fw-semibold d-block mb-1"><?= e($item['product_name']) ?> (<?= (int)$item['quantity'] ?> unit)</small>
                                <select name="item_condition[<?= $item['id'] ?>]" class="form-select form-select-sm">
                                    <option value="Baik">Baik</option>
                                    <option value="Rusak Ringan">Rusak Ringan (Masuk Maintenance)</option>
                                    <option value="Rusak Berat">Rusak Berat (Masuk Maintenance)</option>
                                    <option value="Hilang">Hilang</option>
                                </select>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Tarif Denda Telat / Hari (Rp)</label>
                        <input type="number" name="late_fee_per_day" class="form-control" value="<?= DEFAULT_LATE_FEE_PER_DAY ?>" min="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Denda Kerusakan / Kehilangan (Rp)</label>
                        <input type="number" name="damage_fine_amount" class="form-control" value="0" min="0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Catatan Kerusakan (jika ada)</label>
                        <textarea name="damage_notes" class="form-control" rows="2"></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-semibold">
                        <i class="bi bi-check2-all me-1"></i> Selesaikan Pengembalian
                    </button>
                </form>
            </div>
        </div>
        <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-check-circle-fill text-success fs-1 mb-2"></i>
                <h5 class="fw-bold">Transaksi Selesai</h5>
                <p class="text-muted small mb-0">Alat telah dikembalikan pada <?= formatDate($trx['return_date']) ?>.</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
