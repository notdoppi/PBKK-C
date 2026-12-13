<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="row g-4 justify-content-center">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <h2 class="h4 fw-bold mb-3">Hubungi ShopEase</h2>
            <p class="text-muted">Punya pertanyaan seputar pesanan, pembayaran, atau ketersediaan produk? Tim kami siap membantu.</p>
            <ul class="list-unstyled mt-3">
                <li class="mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Jl. Teknik Kimia, Kampus ITS Sukolilo, Surabaya</li>
                <li class="mb-3"><i class="bi bi-envelope-fill text-primary me-2"></i>support@shopease.local</li>
                <li class="mb-3"><i class="bi bi-telephone-fill text-primary me-2"></i>(031) 599-4251</li>
                <li><i class="bi bi-clock-fill text-primary me-2"></i>Senin – Sabtu, 08:00 – 17:00 WIB</li>
            </ul>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h3 class="h5 fw-bold mb-3">Kirim Pesan</h3>
            <form action="<?= site_url('contact') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="contact_name" class="form-label">Nama Lengkap</label>
                    <input type="text" id="contact_name" name="name" class="form-control" value="<?= old('name') ?>" required>
                </div>
                <div class="mb-3">
                    <label for="contact_email" class="form-label">Email</label>
                    <input type="email" id="contact_email" name="email" class="form-control" value="<?= old('email') ?>" required>
                </div>
                <div class="mb-3">
                    <label for="contact_message" class="form-label">Pesan</label>
                    <textarea id="contact_message" name="message" class="form-control" rows="4" required><?= old('message') ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send me-1"></i> Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
