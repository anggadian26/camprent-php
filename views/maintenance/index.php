<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form method="GET" action="index.php" class="d-flex gap-2">
            <input type="hidden" name="page" value="maintenance">
            <select name="status" class="form-select form-select-sm" style="width: 180px;">
                <option value="">Semua Status</option>
                <option value="Dalam Perbaikan" <?= $status === 'Dalam Perbaikan' ? 'selected' : '' ?>>Dalam Perbaikan</option>
                <option value="Selesai" <?= $status === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>
            <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
        </form>
        <button class="btn btn-sm btn-warning text-dark fw-semibold" data-bs-toggle="modal" data-bs-target="#addMaintenanceModal">
            <i class="bi bi-tools me-1"></i> Tambah Maintenance
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Alat Camping</th>
                    <th>Qty</th>
                    <th>Keluhan / Kerusakan</th>
                    <th>Tgl Masuk</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($maintenances)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada catatan maintenance.</td></tr>
                <?php else: ?>
                    <?php foreach ($maintenances as $m): ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?= e($m['product_name']) ?></div>
                                <small class="text-muted"><?= e($m['product_code']) ?></small>
                            </td>
                            <td><?= (int)$m['quantity'] ?></td>
                            <td>
                                <div><?= e($m['issue_description']) ?></div>
                                <small class="text-muted"><?= e($m['notes']) ?></small>
                            </td>
                            <td><?= formatDate($m['maintenance_date']) ?></td>
                            <td><?= rupiah($m['cost']) ?></td>
                            <td>
                                <span class="badge bg-<?= $m['status'] === 'Selesai' ? 'success' : 'warning text-dark' ?>">
                                    <?= e($m['status']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <?php if ($m['status'] !== 'Selesai'): ?>
                                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#completeModal<?= $m['id'] ?>">
                                        <i class="bi bi-check-lg"></i> Selesai Servis
                                    </button>

                                    <div class="modal fade text-start" id="completeModal<?= $m['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form method="POST" action="<?= url('maintenance', ['action' => 'complete', 'id' => $m['id']]) ?>" class="modal-content">
                                                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                                <div class="modal-header">
                                                    <h6 class="modal-title fw-bold">Selesaikan Maintenance</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="small text-muted">Alat <strong><?= e($m['product_name']) ?></strong> akan dikembalikan ke stok tersedia dengan kondisi <strong>Baik</strong>.</p>
                                                    <div class="mb-3">
                                                        <label class="form-label">Total Biaya Perbaikan (Rp)</label>
                                                        <input type="number" name="cost" class="form-control" value="<?= (float)$m['cost'] ?>" min="0" required>
                                                    </div>
                                                    <div class="mb-0">
                                                        <label class="form-label">Catatan Perbaikan</label>
                                                        <textarea name="notes" class="form-control" rows="2"><?= e($m['notes']) ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-success">Selesaikan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <small class="text-muted">Selesai: <?= formatDate($m['completed_date']) ?></small>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Maintenance -->
<div class="modal fade" id="addMaintenanceModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?= url('maintenance', ['action' => 'store']) ?>" class="modal-content">
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Catat Maintenance Alat Camping</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Pilih Alat Camping</label>
                    <select name="product_id" class="form-select" required>
                        <?php foreach ($products as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= e($p['name']) ?> (Tersedia: <?= $p['stock_available'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <label class="form-label">Jumlah Unit</label>
                        <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="col-8">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="maintenance_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keluhan / Kerusakan</label>
                    <input type="text" name="issue_description" class="form-control" placeholder="Contoh: Resleting tenda macet" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Estimasi Biaya (Rp)</label>
                    <input type="number" name="cost" class="form-control" min="0" value="0">
                </div>
                <div class="mb-0">
                    <label class="form-label">Catatan Tambahan</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning text-dark fw-semibold">Simpan Maintenance</button>
            </div>
        </form>
    </div>
</div>
