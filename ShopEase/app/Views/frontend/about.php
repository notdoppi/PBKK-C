<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">
            <span class="badge bg-primary-subtle text-primary align-self-start mb-2">Tentang ShopEase</span>
            <h1 class="fw-bold mb-3">Digitalisasi Toko Online Modern Berbasis CodeIgniter 4</h1>
            <p class="text-muted lead">
                ShopEase adalah aplikasi e-commerce berbasis web yang dirancang untuk mempermudah pengelolaan katalog produk, persediaan, keranjang belanja, checkout, verifikasi pembayaran manual, hingga pelacakan pengiriman dalam satu sistem terpadu.
            </p>
            <hr class="my-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold"><i class="bi bi-layers text-primary me-2"></i>Arsitektur MVC</h5>
                    <p class="small text-muted">Memisahkan Model, View, dan Controller secara terstruktur sesuai standar CodeIgniter 4.</p>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold"><i class="bi bi-shield-lock text-primary me-2"></i>Keamanan Berlapis</h5>
                    <p class="small text-muted">Password hashing, proteksi CSRF, validasi server-side, dan RBAC via AuthFilter.</p>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold"><i class="bi bi-database-check text-primary me-2"></i>Integritas Data</h5>
                    <p class="small text-muted">Transaksi database atomik, snapshot harga item pesanan, dan relasi foreign key MySQL.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
