<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('catalog') ?>">Katalog</a></li>
        <li class="breadcrumb-item"><a href="<?= site_url('catalog?category=' . urlencode($product['category_slug'])) ?>"><?= esc($product['category_name']) ?></a></li>
        <li class="breadcrumb-item active"><?= esc($product['name']) ?></li>
    </ol>
</nav>

<div class="card border-0 shadow-sm rounded-4 p-4 mb-5">
    <div class="row g-4">
        <div class="col-md-6">
            <?php $mainImage = $images[0]['image'] ?? ($product['primary_image'] ?? null); ?>
            <img id="mainProductImg" src="<?= product_image_url($mainImage) ?>"
                 class="gallery-main border mb-3" alt="<?= esc($product['name']) ?>">

            <?php if (count($images) > 1): ?>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($images as $img): ?>
                        <img src="<?= product_image_url($img['image']) ?>"
                             class="thumb-preview" style="cursor: pointer;"
                             onclick="document.getElementById('mainProductImg').src=this.src"
                             alt="<?= esc($product['name']) ?>">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-6 d-flex flex-column">
            <div class="mb-2">
                <span class="badge bg-primary-subtle text-primary"><?= esc($product['category_name']) ?></span>
                <?php if ((int) $product['stock'] > 0): ?>
                    <span class="badge bg-success">Stok Tersedia: <?= (int) $product['stock'] ?></span>
                <?php else: ?>
                    <span class="badge bg-danger">Stok Habis</span>
                <?php endif; ?>
            </div>

            <h1 class="h3 fw-bold mb-2"><?= esc($product['name']) ?></h1>
            <div class="fs-2 fw-bold text-primary mb-3"><?= format_rupiah($product['price']) ?></div>

            <h6 class="fw-semibold">Deskripsi Produk</h6>
            <p class="text-muted mb-4"><?= nl2br(esc($product['description'] ?? 'Tidak ada deskripsi tambahan.')) ?></p>

            <div class="mt-auto">
                <?php if ((int) $product['stock'] === 0): ?>
                    <button type="button" class="btn btn-secondary w-100 py-2" disabled>
                        <i class="bi bi-x-circle me-1"></i> Stok Habis
                    </button>
                <?php elseif (session()->get('isLoggedIn') && session()->get('role') === 'customer'): ?>
                    <form action="<?= site_url('cart/add') ?>" method="POST" class="row g-2 align-items-end">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $product['id_product'] ?>">
                        <div class="col-4">
                            <label for="quantity" class="form-label small fw-semibold">Jumlah</label>
                            <input type="number" id="quantity" name="quantity" class="form-control"
                                   min="1" max="<?= (int) $product['stock'] ?>" value="1" required>
                        </div>
                        <div class="col-8">
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                                <i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang
                            </button>
                        </div>
                    </form>
                <?php elseif (! session()->get('isLoggedIn')): ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Membeli
                    </a>
                <?php else: ?>
                    <div class="alert alert-info mb-0 small">
                        Anda sedang login sebagai <strong><?= esc(session()->get('role')) ?></strong>. Fitur belanja tersedia untuk akun Customer.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if (! empty($related)): ?>
    <section>
        <h3 class="h5 fw-bold mb-3">Produk Terkait</h3>
        <div class="row g-3">
            <?php foreach ($related as $r): ?>
                <div class="col-6 col-md-3">
                    <div class="card product-card h-100">
                        <img src="<?= product_image_url($r['primary_image'] ?? null) ?>" class="card-img-top" alt="<?= esc($r['name']) ?>">
                        <div class="card-body d-flex flex-column">
                            <h6 class="fw-bold mb-1"><?= esc($r['name']) ?></h6>
                            <p class="text-primary fw-bold mb-2"><?= format_rupiah($r['price']) ?></p>
                            <a href="<?= site_url('product/' . $r['id_product']) ?>" class="btn btn-outline-primary btn-sm mt-auto">Lihat</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<?= $this->endSection() ?>
