<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-4"><i class="bi bi-bag-check text-primary me-2"></i>Checkout Pesanan</h1>

<form action="<?= site_url('checkout/process') ?>" method="POST" id="checkoutForm">
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-lg-7">
            <!-- Alamat Pengiriman -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt text-primary me-2"></i>Alamat Pengiriman</h5>

                <?php if (! empty($addresses)): ?>
                    <div class="mb-3">
                        <?php foreach ($addresses as $idx => $addr): ?>
                            <label class="d-block border rounded-3 p-3 mb-2" style="cursor: pointer;">
                                <div class="form-check">
                                    <input class="form-check-input address-radio" type="radio" name="id_address"
                                           value="<?= (int) $addr['id_address'] ?>"
                                           <?= $idx === 0 ? 'checked' : '' ?>>
                                    <div class="form-check-label">
                                        <strong><?= esc($addr['recipient_name']) ?></strong>
                                        <span class="text-muted"> (<?= esc($addr['phone']) ?>)</span>
                                        <?php if ((int) $addr['is_default'] === 1): ?>
                                            <span class="badge bg-primary-subtle text-primary ms-1">Utama</span>
                                        <?php endif; ?>
                                        <div class="small text-muted mt-1">
                                            <?= esc($addr['address']) ?>, <?= esc($addr['city']) ?>, <?= esc($addr['province']) ?> <?= esc($addr['postal_code']) ?>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        <?php endforeach; ?>

                        <label class="d-block border rounded-3 p-3" style="cursor: pointer;">
                            <div class="form-check">
                                <input class="form-check-input address-radio" type="radio" name="id_address" value="">
                                <span class="form-check-label fw-semibold">+ Gunakan Alamat Pengiriman Baru</span>
                            </div>
                        </label>
                    </div>
                <?php endif; ?>

                <div id="newAddressFields" class="<?= ! empty($addresses) ? 'd-none' : '' ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Penerima</label>
                            <input type="text" name="recipient_name" class="form-control" value="<?= old('recipient_name', session()->get('name')) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">No. Telepon</label>
                            <input type="text" name="phone" class="form-control" value="<?= old('phone') ?>" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat Lengkap</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan"><?= old('address') ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kota / Kabupaten</label>
                            <input type="text" name="city" class="form-control" value="<?= old('city') ?>">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Provinsi</label>
                            <input type="text" name="province" class="form-control" value="<?= old('province') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Kode Pos</label>
                            <input type="text" name="postal_code" class="form-control" value="<?= old('postal_code') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Metode Pembayaran & Catatan -->
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-credit-card text-primary me-2"></i>Metode Pembayaran Manual</h5>
                <div class="mb-3">
                    <select name="payment_method" class="form-select">
                        <option value="Transfer Bank BCA">Transfer Bank BCA (123-456-7890 a.n. ShopEase Store)</option>
                        <option value="Transfer Bank Mandiri">Transfer Bank Mandiri (140-0012-3456-78 a.n. ShopEase Store)</option>
                        <option value="Transfer Bank BRI">Transfer Bank BRI (0021-01-009876-50-1 a.n. ShopEase Store)</option>
                        <option value="QRIS ShopEase">QRIS ShopEase Official</option>
                    </select>
                </div>
                <div>
                    <label class="form-label small fw-semibold">Catatan Pesanan (Opsional)</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Contoh: Packing bubble wrap tambahan"><?= old('notes') ?></textarea>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Ringkasan Pesanan</h5>
                <ul class="list-group list-group-flush mb-3">
                    <?php foreach ($items as $item): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold"><?= esc($item['name']) ?></div>
                                <small class="text-muted"><?= (int) $item['quantity'] ?> &times; <?= format_rupiah($item['price']) ?></small>
                            </div>
                            <span class="fw-semibold"><?= format_rupiah($item['subtotal']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span><?= format_rupiah($subtotal) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Ongkos Kirim (Flat Reguler)</span>
                    <span><?= format_rupiah($shippingCost) ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold fs-5">Total Bayar</span>
                    <span class="fw-bold fs-4 text-primary"><?= format_rupiah($total) ?></span>
                </div>

                <button type="submit" id="btnSubmitCheckout" class="btn btn-primary w-100 py-2 fw-semibold">
                    <i class="bi bi-lock-fill me-1"></i> Konfirmasi & Buat Pesanan
                </button>
                <a href="<?= site_url('cart') ?>" class="btn btn-outline-secondary w-100 btn-sm mt-2">
                    Kembali ke Keranjang
                </a>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.address-radio').forEach(radio => {
    radio.addEventListener('change', function () {
        const box = document.getElementById('newAddressFields');
        if (this.value === '') {
            box.classList.remove('d-none');
        } else {
            box.classList.add('d-none');
        }
    });
});

document.getElementById('checkoutForm')?.addEventListener('submit', function () {
    const btn = document.getElementById('btnSubmitCheckout');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses Pesanan...';
    }
});
</script>
<?= $this->endSection() ?>
