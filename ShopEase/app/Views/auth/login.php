<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center py-4">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white text-center p-4">
                <h3 class="fw-bold mb-1"><i class="bi bi-bag-heart-fill me-2"></i>ShopEase</h3>
                <p class="mb-0 opacity-75">Login Pengguna</p>
            </div>
            <div class="card-body p-4">
                <?php if (isset($validation)): ?>
                    <div class="alert alert-danger">
                        <?= $validation->listErrors() ?>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('login') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                               value="<?= old('email') ?>"
                               placeholder="Masukkan email" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Masukkan password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </button>
                </form>

                <hr class="my-4">

                <p class="text-center mb-3">
                    Belum memiliki akun?
                    <a href="<?= site_url('register') ?>" class="fw-semibold text-decoration-none">Registrasi di sini</a>
                </p>

                <div class="bg-light border rounded-3 p-3 small">
                    <div class="fw-semibold text-secondary mb-1"><i class="bi bi-info-circle me-1"></i>Akun Demo Praktikum:</div>
                    <div><strong>Admin:</strong> <code>admin@shopease.com</code> / <code>Admin123!</code></div>
                    <div><strong>Operator:</strong> <code>operator@shopease.com</code> / <code>Operator123!</code></div>
                    <div><strong>Customer:</strong> <code>budi@shopease.com</code> / <code>Customer123!</code></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
