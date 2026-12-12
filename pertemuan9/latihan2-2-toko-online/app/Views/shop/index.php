<?= $this->extend('layout/shop') ?>
<?= $this->section('content') ?>
<div class="p-4 p-md-5 mb-4 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #4338ca, #6366f1);">
    <h1 class="fw-bold mb-2">Selamat Datang di Toko Online CI4</h1>
    <p class="lead mb-0">Temukan produk elektronik, fashion, dan olahraga terbaik dengan proses checkout cepat &amp; aman.</p>
</div>

<div class="mb-4 d-flex flex-wrap gap-2">
    <a href="<?= site_url('/') ?>" class="btn btn-sm <?= $activeKategori === '' ? 'btn-primary' : 'btn-outline-primary' ?>">Semua Kategori</a>
    <?php foreach ($kategoriList as $kat): ?>
        <a href="<?= site_url('kategori/' . rawurlencode($kat)) ?>" class="btn btn-sm <?= $activeKategori === $kat ? 'btn-primary' : 'btn-outline-primary' ?>"><?= esc($kat) ?></a>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <?php if (empty($barang)): ?>
        <div class="col-12"><div class="alert alert-info">Produk tidak ditemukan.</div></div>
    <?php else: ?>
        <?php foreach ($barang as $b): ?>
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="<?= base_url('uploads/barang/' . esc($b['gambar'])) ?>" class="card-img-top" style="height:180px; object-fit:cover;" alt="<?= esc($b['nama_brg']) ?>">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-light text-primary border align-self-start mb-2"><?= esc($b['kategori']) ?></span>
                        <h6 class="card-title fw-bold mb-1"><?= esc($b['nama_brg']) ?></h6>
                        <p class="text-primary fw-bold fs-5 mb-1">Rp <?= number_format($b['harga'], 0, ',', '.') ?></p>
                        <small class="text-muted mb-3">Stok: <?= esc($b['stok']) ?></small>
                        <div class="mt-auto d-grid gap-1">
                            <a href="<?= site_url('cart/add/' . $b['id_brg']) ?>" class="btn btn-primary btn-sm"><i class="fas fa-cart-plus me-1"></i>Tambah ke Keranjang</a>
                            <a href="<?= site_url('barang/' . $b['id_brg']) ?>" class="btn btn-outline-secondary btn-sm">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
