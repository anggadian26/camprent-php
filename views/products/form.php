<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><?= e($pageTitle) ?></h6>
                <a href="<?= url('products') ?>" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?= $actionUrl ?>">
                    <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Kode Alat</label>
                            <input type="text" name="code" class="form-control" value="<?= e($product['code'] ?? '') ?>" placeholder="CMP-007" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-medium">Nama Alat Camping</label>
                            <input type="text" name="name" class="form-control" value="<?= e($product['name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Kategori</label>
                            <input type="text" name="category" class="form-control" value="<?= e($product['category'] ?? '') ?>" placeholder="Tenda / Carrier / Masak" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Harga Sewa / Hari (Rp)</label>
                            <input type="number" name="daily_price" class="form-control" min="0" value="<?= e($product['daily_price'] ?? 0) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Total Stok</label>
                            <input type="number" name="stock_total" class="form-control" min="0" value="<?= e($product['stock_total'] ?? 1) ?>" required>
                        </div>
                        <?php if ($product): ?>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Stok Tersedia</label>
                            <input type="number" name="stock_available" class="form-control" min="0" value="<?= e($product['stock_available']) ?>" required>
                        </div>
                        <?php endif; ?>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Kondisi</label>
                            <select name="condition_status" class="form-select">
                                <?php foreach (['Baik', 'Perlu Maintenance', 'Rusak'] as $opt): ?>
                                    <option value="<?= $opt ?>" <?= ($product['condition_status'] ?? 'Baik') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Deskripsi / Spesifikasi</label>
                            <textarea name="description" class="form-control" rows="3"><?= e($product['description'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="<?= url('products') ?>" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-success px-4">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
