<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center py-4">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white text-center p-4">
                <h3 class="fw-bold mb-1"><i class="bi bi-bag-heart-fill me-2"></i>ShopEase</h3>
                <p class="mb-0 opacity-75">Registrasi Akun Customer Baru</p>
            </div>
            <div class="card-body p-4">
                <?php if (isset($validation)): ?>
                    <div class="alert alert-danger">
                        <?= $validation->listErrors() ?>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('register') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" id="name" name="name" class="form-control"
                               value="<?= old('name') ?>"
                               placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="<?= old('email') ?>"
                               placeholder="nama@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">Nomor Telepon</label>
                        <input type="text" id="phone" name="phone" class="form-control"
                               value="<?= old('phone') ?>"
                               placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label fw-semibold">Alamat</label>
                        <textarea id="address" name="address" class="form-control" rows="2"
                                  placeholder="Alamat lengkap pengiriman"><?= old('address') ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input type="password" id="password" name="password" class="form-control"
                                   placeholder="Minimal 8 karakter" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="password_confirm" class="form-label fw-semibold">Konfirmasi Password</label>
                            <input type="password" id="password_confirm" name="password_confirm" class="form-control"
                                   placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
                    </button>
                </form>

                <hr class="my-4">

                <p class="text-center mb-0">
                    Sudah memiliki akun?
                    <a href="<?= site_url('login') ?>" class="fw-semibold text-decoration-none">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
