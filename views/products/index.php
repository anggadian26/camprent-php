<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form method="GET" action="index.php" class="d-flex flex-wrap gap-2">
            <input type="hidden" name="page" value="products">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama / kode alat..." value="<?= e($search) ?>" style="width: 220px;">
            <select name="category" class="form-select form-select-sm" style="width: 170px;">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-search"></i> Filter</button>
        </form>
        <a href="<?= url('products', ['action' => 'create']) ?>" class="btn btn-sm btn-success">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Harga / Hari</th>
                    <th>Stok Tersedia</th>
                    <th>Kondisi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">Produk tidak ditemukan.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <?php
                            $condBadge = match($p['condition_status']) {
                                'Baik' => 'success',
                                'Perlu Maintenance' => 'warning text-dark',
                                default => 'danger',
                            };
                        ?>
                        <tr>
                            <td><span class="badge bg-light text-dark border"><?= e($p['code']) ?></span></td>
                            <td>
                                <div class="fw-semibold"><?= e($p['name']) ?></div>
                                <small class="text-muted"><?= e($p['description']) ?></small>
                            </td>
                            <td><?= e($p['category']) ?></td>
                            <td><?= rupiah($p['daily_price']) ?></td>
                            <td>
                                <span class="fw-bold <?= $p['stock_available'] > 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= (int)$p['stock_available'] ?>
                                </span> / <?= (int)$p['stock_total'] ?>
                            </td>
                            <td><span class="badge bg-<?= $condBadge ?>"><?= e($p['condition_status']) ?></span></td>
                            <td class="text-end">
                                <a href="<?= url('products', ['action' => 'edit', 'id' => $p['id']]) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= url('products', ['action' => 'delete', 'id' => $p['id']]) ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
