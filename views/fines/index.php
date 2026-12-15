<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total Denda Belum Lunas</small>
                <h4 class="fw-bold text-danger mb-0"><?= rupiah($summary['unpaid_total']) ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total Denda Sudah Lunas</small>
                <h4 class="fw-bold text-success mb-0"><?= rupiah($summary['paid_total']) ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Tagihan Belum Dibayar</small>
                    <h4 class="fw-bold mb-0"><?= (int)$summary['unpaid_count'] ?> Kasus</h4>
                </div>
                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addFineModal">
                    <i class="bi bi-plus-lg"></i> Tambah Denda
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form method="GET" action="index.php" class="d-flex flex-wrap gap-2">
            <input type="hidden" name="page" value="fines">
            <select name="type" class="form-select form-select-sm" style="width: 170px;">
                <option value="">Semua Jenis Denda</option>
                <?php foreach (['Terlambat', 'Barang Rusak', 'Hilang', 'Lainnya'] as $tp): ?>
                    <option value="<?= $tp ?>" <?= $type === $tp ? 'selected' : '' ?>><?= $tp ?></option>
                <?php endforeach; ?>
            </select>
            <select name="status" class="form-select form-select-sm" style="width: 160px;">
                <option value="">Semua Status</option>
                <?php foreach (['Belum Lunas', 'Lunas'] as $st): ?>
                    <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Invoice</th>
                    <th>Penyewa</th>
                    <th>Jenis Denda</th>
                    <th>Nominal</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($fines)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data denda.</td></tr>
                <?php else: ?>
                    <?php foreach ($fines as $f): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($f['invoice_code']) ?></td>
                            <td>
                                <div><?= e($f['customer_name']) ?></div>
                                <small class="text-muted"><?= e($f['customer_phone']) ?></small>
                            </td>
                            <td><span class="badge bg-secondary-subtle text-dark"><?= e($f['fine_type']) ?></span></td>
                            <td class="fw-bold text-danger"><?= rupiah($f['amount']) ?></td>
                            <td><?= e($f['description']) ?></td>
                            <td>
                                <span class="badge bg-<?= $f['payment_status'] === 'Lunas' ? 'success' : 'warning text-dark' ?>">
                                    <?= e($f['payment_status']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <?php if ($f['payment_status'] !== 'Lunas'): ?>
                                    <a href="<?= url('fines', ['action' => 'markPaid', 'id' => $f['id']]) ?>"
                                       class="btn btn-sm btn-success"
                                       onclick="return confirm('Tandai denda ini sebagai Lunas?')">
                                        <i class="bi bi-check-lg"></i> Tandai Lunas
                                    </a>
                                <?php else: ?>
                                    <small class="text-muted"><?= formatDate($f['paid_at']) ?></small>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Denda -->
<div class="modal fade" id="addFineModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?= url('fines', ['action' => 'store']) ?>" class="modal-content">
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Catat Denda Manual</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Transaksi Terkait</label>
                    <select name="transaction_id" class="form-select" required>
                        <?php foreach ($transactions as $t): ?>
                            <option value="<?= $t['id'] ?>"><?= e($t['invoice_code']) ?> — <?= e($t['customer_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis Denda</label>
                    <select name="fine_type" class="form-select" required>
                        <option value="Terlambat">Terlambat</option>
                        <option value="Barang Rusak">Barang Rusak</option>
                        <option value="Hilang">Hilang</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nominal Denda (Rp)</label>
                    <input type="number" name="amount" class="form-control" min="0" required>
                </div>
                <div class="mb-0">
                    <label class="form-label">Keterangan</label>
                    <textarea name="description" class="form-control" rows="2" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Simpan Denda</button>
            </div>
        </form>
    </div>
</div>
