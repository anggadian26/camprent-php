<form method="POST" action="<?= url('transactions', ['action' => 'store']) ?>">
    <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Data Penyewa & Jadwal</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nama Lengkap Penyewa</label>
                        <input type="text" name="customer_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">No. HP / WhatsApp</label>
                        <input type="text" name="customer_phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">No. KTP / SIM (Jaminan)</label>
                        <input type="text" name="customer_id_card" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-medium">Tanggal Pinjam</label>
                            <input type="date" name="borrow_date" id="borrow_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-medium">Rencana Kembali</label>
                            <input type="date" name="due_date" id="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+2 days')) ?>" required>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-medium">Catatan</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Opsional..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Daftar Alat Camping yang Disewa</h6>
                    <button type="button" class="btn btn-sm btn-outline-success" id="addItemRow">
                        <i class="bi bi-plus-lg"></i> Tambah Baris
                    </button>
                </div>
                <div class="card-body">
                    <div id="rentalItemsContainer">
                        <div class="row g-2 align-items-end mb-2 rental-item-row">
                            <div class="col-7">
                                <label class="form-label small text-muted">Pilih Alat</label>
                                <select name="product_id[]" class="form-select product-select" required>
                                    <option value="" data-price="0">-- Pilih Alat Camping --</option>
                                    <?php foreach ($products as $p): ?>
                                        <option value="<?= $p['id'] ?>" data-price="<?= $p['daily_price'] ?>">
                                            <?= e($p['name']) ?> (Stok: <?= $p['stock_available'] ?>) — <?= rupiah($p['daily_price']) ?>/hr
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-3">
                                <label class="form-label small text-muted">Jumlah</label>
                                <input type="number" name="quantity[]" class="form-control qty-input" min="1" value="1" required>
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-outline-danger w-100 remove-row" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-light border mt-4 d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted d-block">Estimasi Biaya Sewa (<span id="totalDaysLabel">2</span> hari)</small>
                            <h4 class="fw-bold text-success mb-0" id="estimatedTotal">Rp 0</h4>
                        </div>
                        <button type="submit" class="btn btn-success px-4 py-2 fw-semibold">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Transaksi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
