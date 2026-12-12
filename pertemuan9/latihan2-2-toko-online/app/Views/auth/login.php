<?= $this->extend('layout/shop') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center my-4">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm p-4">
            <h3 class="fw-bold text-center mb-3">Login Toko Online</h3>
            <form action="<?= site_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <div class="mt-3 p-3 bg-light rounded small">
                <strong>Akun Demo:</strong><br>
                Admin: <code>admin</code> / <code>admin123</code><br>
                Customer: <code>customer</code> / <code>customer123</code>
            </div>
            <div class="text-center mt-3 small">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar di sini</a></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
