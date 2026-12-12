<?= $this->extend('layout/shop') ?>
<?= $this->section('content') ?>
<div class="card border-0 shadow-sm p-4">
    <div class="row g-4 align-items-center">
        <div class="col-md-5">
            <img src="<?= base_url('uploads/barang/' . esc($barang['gambar'])) ?>" class="img-fluid rounded-3 border w-100" alt="<?= esc($barang['nama_brg']) ?>">
        </div>
        <div class="col-md-7">
            <span class="badge bg-primary mb-2"><?= esc($barang['kategori']) ?></span>
            <h2 class="fw-bold"><?= esc($barang['nama_brg']) ?></h2>
            <h3 class="text-primary fw-bold my-3">Rp <?= number_format($barang['harga'], 0, ',', '.') ?></h3>
            <p class="text-muted"><?= esc($barang['keterangan']) ?></p>
            <p><strong>Stok tersedia:</strong> <?= esc($barang['stok']) ?> unit</p>
            <div class="d-flex gap-2 mt-4">
                <a href="<?= site_url('cart/add/' . $barang['id_brg']) ?>" class="btn btn-primary btn-lg"><i class="fas fa-cart-plus me-2"></i>Tambah ke Keranjang</a>
                <a href="<?= site_url('/') ?>" class="btn btn-outline-secondary btn-lg">Kembali</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
