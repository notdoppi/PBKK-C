<?= $this->extend('layout/shop') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center my-4">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm p-4">
            <h3 class="fw-bold text-center mb-3">Daftar Akun Customer</h3>
            <form action="<?= site_url('register') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" value="<?= old('nama') ?>" required></div>
                <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" value="<?= old('username') ?>" required></div>
                <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" minlength="5" required></div>
                <button type="submit" class="btn btn-primary w-100">Daftar</button>
            </form>
            <div class="text-center mt-3 small">Sudah punya akun? <a href="<?= site_url('login') ?>">Login</a></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
