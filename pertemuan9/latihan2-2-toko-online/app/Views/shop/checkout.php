<?= $this->extend('layout/shop') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Informasi Pengiriman &amp; Pembayaran</div>
            <div class="card-body">
                <form action="<?= site_url('checkout/process') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap Pemesan</label>
                        <input type="text" name="nama" class="form-control" value="<?= old('nama', session()->get('shop_nama') ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Lengkap Pengiriman</label>
                        <textarea name="alamat" rows="3" class="form-control" required><?= old('alamat') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jasa Pengiriman</label>
                        <select name="jasa_pengiriman" class="form-select">
                            <option>JNE Reguler</option>
                            <option>J&amp;T Express</option>
                            <option>SiCepat</option>
                            <option>GoSend Instant</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select">
                            <option>Transfer BCA</option>
                            <option>Transfer BRI</option>
                            <option>Transfer Mandiri</option>
                            <option>QRIS</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg w-100"><i class="fas fa-check-circle me-1"></i>Buat Pesanan Sekarang</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Ringkasan Belanja</div>
            <div class="card-body">
                <ul class="list-group list-group-flush mb-3">
                    <?php foreach ($cart as $item): ?>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span><?= esc($item['nama_brg']) ?> <small class="text-muted">× <?= $item['qty'] ?></small></span>
                            <strong>Rp <?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="d-flex justify-content-between fs-5 fw-bold text-primary">
                    <span>Total Bayar</span>
                    <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
