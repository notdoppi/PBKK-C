<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Login Admin — Tokobuah') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <i class="fas fa-apple-alt fa-3x text-success mb-2"></i>
                            <h3 class="fw-bold mb-1">Tokobuah Admin</h3>
                            <p class="text-muted small">Silakan login untuk mengelola produk</p>
                        </div>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')) ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')) ?></div>
                        <?php endif; ?>

                        <form action="<?= site_url('admin/login') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Username atau Email</label>
                                <input type="text" name="username" class="form-control" value="<?= old('username') ?>" placeholder="admin" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-semibold py-2"><i class="fas fa-sign-in-alt me-1"></i>Login</button>
                        </form>

                        <div class="mt-4 p-3 bg-light rounded small">
                            <strong>Akun Demo:</strong><br>
                            Username: <code>admin</code> | Password: <code>admin123</code>
                        </div>
                        <div class="text-center mt-3">
                            <a href="<?= site_url('/') ?>" class="text-decoration-none small"><i class="fas fa-arrow-left me-1"></i>Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
