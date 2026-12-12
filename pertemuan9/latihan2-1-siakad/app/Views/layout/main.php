<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'SIAKAD — Sistem Informasi Akademik') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6fb; }
        .sidebar { min-width: 245px; max-width: 245px; min-height: 100vh; background: linear-gradient(180deg, #1e3a8a 0%, #1d4ed8 100%); }
        .sidebar .nav-link { color: rgba(255,255,255,.82); border-radius: .4rem; margin-bottom: .2rem; padding: .6rem .9rem; font-size: .92rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,.18); font-weight: 600; }
        .sidebar .section-label { font-size: .72rem; letter-spacing: .08em; color: rgba(255,255,255,.55); text-transform: uppercase; margin: 1rem .5rem .4rem; }
    </style>
</head>
<body>
<?php $uri = uri_string(); ?>
<div class="d-flex">
    <aside class="sidebar p-3 d-flex flex-column text-white">
        <a href="<?= site_url('dashboard') ?>" class="text-white text-decoration-none d-flex align-items-center mb-3 px-2">
            <i class="fas fa-graduation-cap fa-2x me-2"></i>
            <div>
                <div class="fw-bold lh-1">SIAKAD CI4</div>
                <small class="text-white-50">Sistem Akademik</small>
            </div>
        </a>
        <hr class="border-light opacity-25 my-2">
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link <?= ($uri === '' || $uri === 'dashboard') ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
        </ul>
        <div class="section-label">Master Data</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link <?= $uri === 'jurusan' ? 'active' : '' ?>" href="<?= site_url('jurusan') ?>"><i class="fas fa-university me-2"></i>Jurusan / Fakultas</a></li>
            <li class="nav-item"><a class="nav-link <?= $uri === 'prodi' ? 'active' : '' ?>" href="<?= site_url('prodi') ?>"><i class="fas fa-sitemap me-2"></i>Program Studi</a></li>
            <li class="nav-item"><a class="nav-link <?= $uri === 'matakuliah' ? 'active' : '' ?>" href="<?= site_url('matakuliah') ?>"><i class="fas fa-book me-2"></i>Mata Kuliah</a></li>
            <li class="nav-item"><a class="nav-link <?= $uri === 'dosen' ? 'active' : '' ?>" href="<?= site_url('dosen') ?>"><i class="fas fa-chalkboard-teacher me-2"></i>Dosen</a></li>
            <li class="nav-item"><a class="nav-link <?= $uri === 'mahasiswa' ? 'active' : '' ?>" href="<?= site_url('mahasiswa') ?>"><i class="fas fa-user-graduate me-2"></i>Mahasiswa</a></li>
        </ul>
        <div class="section-label">Akademik</div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link <?= $uri === 'tahun-akademik' ? 'active' : '' ?>" href="<?= site_url('tahun-akademik') ?>"><i class="fas fa-calendar-alt me-2"></i>Tahun Akademik</a></li>
            <li class="nav-item"><a class="nav-link <?= $uri === 'krs' ? 'active' : '' ?>" href="<?= site_url('krs') ?>"><i class="fas fa-clipboard-list me-2"></i>KRS</a></li>
            <li class="nav-item"><a class="nav-link <?= $uri === 'nilai' ? 'active' : '' ?>" href="<?= site_url('nilai') ?>"><i class="fas fa-edit me-2"></i>Input Nilai</a></li>
            <li class="nav-item"><a class="nav-link <?= $uri === 'khs' ? 'active' : '' ?>" href="<?= site_url('khs') ?>"><i class="fas fa-file-alt me-2"></i>KHS</a></li>
            <li class="nav-item"><a class="nav-link <?= $uri === 'transkrip' ? 'active' : '' ?>" href="<?= site_url('transkrip') ?>"><i class="fas fa-award me-2"></i>Transkrip Nilai</a></li>
        </ul>
        <div class="mt-auto pt-3 border-top border-light border-opacity-25">
            <a href="<?= site_url('logout') ?>" class="btn btn-outline-light btn-sm w-100"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
        </div>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-primary"><?= esc($title ?? 'SIAKAD') ?></h5>
            <div class="small text-muted">
                <i class="fas fa-user-circle me-1"></i><?= esc(session()->get('siakad_full_name') ?? 'Admin') ?>
                <span class="badge bg-primary ms-1"><?= esc(session()->get('siakad_level') ?? 'admin') ?></span>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </main>

        <footer class="bg-white border-top py-2 px-4 text-muted small text-center">
            &copy; <?= date('Y') ?> SIAKAD CodeIgniter 4 — Latihan 2.1 PBKK
        </footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
