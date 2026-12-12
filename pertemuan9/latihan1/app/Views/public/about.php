<?= $this->extend('public/_layout') ?>
<?= $this->section('content') ?>
<div class="container my-5">
    <div class="card shadow-sm border-0 p-4">
        <h1 class="fw-bold text-success mb-3"><i class="fas fa-info-circle me-2"></i>Tentang Tokobuah</h1>
        <p class="lead">Halaman <strong>About</strong> ini dibuat sebagai implementasi <strong>Modul 2.2 (Fungsi Router dan Controller)</strong> serta <strong>Modul 2.3 (Bootstrap View)</strong> pada CodeIgniter 4.</p>
        <hr>
        <h5 class="fw-bold mt-3">Cakupan Modul Latihan 1:</h5>
        <ul class="list-group list-group-flush">
            <li class="list-group-item">2.1 Instalasi &amp; Konfigurasi CodeIgniter 4 (<code>.env</code>, Database MySQL)</li>
            <li class="list-group-item">2.2 Fungsi Router dan Controller (<code>/</code>, <code>/about</code>, <code>/contact</code>)</li>
            <li class="list-group-item">2.3 Menggunakan Bootstrap 5 untuk View Aplikasi</li>
            <li class="list-group-item">2.4 Menggunakan Template Bootstrap SBAdmin &amp; Partials (Head, Navbar, Sidebar, Breadcrumb, Footer, Modal)</li>
            <li class="list-group-item">2.5 Mengenal Model dan CRUD Produk (<code>ProductModel</code>)</li>
            <li class="list-group-item">2.6 Penanganan File Upload Gambar Produk dengan Validasi &amp; Cleanup</li>
            <li class="list-group-item">2.7 Mengatur Akses User (Login, Logout, Session, <code>AuthFilter</code>)</li>
        </ul>
    </div>
</div>
<?= $this->endSection() ?>
