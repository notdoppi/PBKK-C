<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ShopEase Online Store') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/shopease.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= site_url('/') ?>">
            <i class="bi bi-bag-heart-fill text-primary"></i>
            <span>ShopEase</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() === '' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_starts_with(uri_string(), 'catalog') ? 'active' : '' ?>" href="<?= site_url('catalog') ?>">Katalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() === 'about' ? 'active' : '' ?>" href="<?= site_url('about') ?>">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= uri_string() === 'contact' ? 'active' : '' ?>" href="<?= site_url('contact') ?>">Kontak</a>
                </li>
            </ul>

            <form class="d-flex me-lg-3 my-2 my-lg-0" action="<?= site_url('catalog') ?>" method="get">
                <div class="input-group input-group-sm">
                    <input type="search" name="q" class="form-control" placeholder="Cari produk..." value="<?= esc(service('request')->getGet('q') ?? '') ?>">
                    <button class="btn btn-primary" type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
                </div>
            </form>

            <ul class="navbar-nav align-items-lg-center gap-2">
                <?php if (session()->get('isLoggedIn')): ?>
                    <?php if (session()->get('role') === 'customer'): ?>
                        <?php $cartCount = cart_item_count(); ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm position-relative" href="<?= site_url('cart') ?>">
                                <i class="bi bi-cart3"></i> Keranjang
                                <?php if ($cartCount > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        <?= $cartCount ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php elseif (session()->get('role') === 'admin'): ?>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm" href="<?= site_url('admin') ?>">
                                <i class="bi bi-speedometer2"></i> Panel Admin
                            </a>
                        </li>
                    <?php elseif (session()->get('role') === 'operator'): ?>
                        <li class="nav-item">
                            <a class="btn btn-info btn-sm" href="<?= site_url('operator') ?>">
                                <i class="bi bi-box-seam"></i> Panel Operator
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= esc(session()->get('name')) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <?php if (session()->get('role') === 'customer'): ?>
                                <li><a class="dropdown-item" href="<?= site_url('account') ?>"><i class="bi bi-person me-2"></i>Profil & Alamat</a></li>
                                <li><a class="dropdown-item" href="<?= site_url('orders') ?>"><i class="bi bi-receipt me-2"></i>Riwayat Pesanan</a></li>
                                <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li>
                                <form action="<?= site_url('logout') ?>" method="post" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm" href="<?= site_url('login') ?>">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm" href="<?= site_url('register') ?>">Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <ul class="mb-0">
                    <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</main>

<footer class="bg-dark text-light py-4 mt-5">
    <div class="container">
        <div class="row gy-3 align-items-center">
            <div class="col-md-6">
                <h5 class="fw-bold mb-1"><i class="bi bi-bag-heart-fill text-primary me-2"></i>ShopEase Online Store</h5>
                <p class="text-secondary small mb-0">Belanja online mudah, transparan, dan terpercaya. Dibangun dengan CodeIgniter 4, MySQL, dan Bootstrap 5.</p>
            </div>
            <div class="col-md-6 text-md-end small text-secondary">
                <a href="<?= site_url('catalog') ?>" class="text-decoration-none text-light me-3">Katalog</a>
                <a href="<?= site_url('about') ?>" class="text-decoration-none text-light me-3">Tentang Kami</a>
                <a href="<?= site_url('contact') ?>" class="text-decoration-none text-light">Kontak</a>
                <div class="mt-2">&copy; <?= date('Y') ?> ShopEase &bull; PBKK / Web Framework</div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
