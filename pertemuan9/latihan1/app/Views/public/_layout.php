<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Tokobuah') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>"><i class="fas fa-apple-alt me-2"></i>Tokobuah</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link <?= uri_string() === '' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link <?= uri_string() === 'about' ? 'active' : '' ?>" href="<?= site_url('about') ?>">About</a></li>
                    <li class="nav-item"><a class="nav-link <?= uri_string() === 'contact' ? 'active' : '' ?>" href="<?= site_url('contact') ?>">Contact</a></li>
                </ul>
                <div class="d-flex">
                    <?php if (session()->get('isLoggedIn')): ?>
                        <a href="<?= site_url('admin') ?>" class="btn btn-light btn-sm me-2"><i class="fas fa-tachometer-alt me-1"></i>Dashboard Admin</a>
                        <a href="<?= site_url('admin/logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
                    <?php else: ?>
                        <a href="<?= site_url('admin/login') ?>" class="btn btn-light btn-sm"><i class="fas fa-sign-in-alt me-1"></i>Login Admin</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="bg-dark text-white py-3 mt-5">
        <div class="container text-center small">
            &copy; <?= date('Y') ?> Tokobuah — Latihan 1 PBKK CodeIgniter 4 (Modul 2.1 – 2.7)
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
