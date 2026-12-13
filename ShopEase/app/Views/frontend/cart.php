<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<h1 class="h3 fw-bold mb-4"><i class="bi bi-cart3 text-primary me-2"></i>Keranjang Belanja</h1>

<?php if (empty($items)): ?>
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
        <i class="bi bi-cart-x fs-1 text-muted mb-3"></i>
        <h4>Keranjang Anda Masih Kosong</h4>
        <p class="text-muted">Yuk mulai jelajahi katalog produk ShopEase dan tambahkan barang favorit Anda.</p>
        <div>
            <a href="<?= site_url('catalog') ?>" class="btn btn-primary px-4">Belanja Sekarang</a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th style="width: 150px;">Kuantitas</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?= product_image_url($item['primary_image'] ?? null) ?>" class="thumb-preview" alt="<?= esc($item['name']) ?>">
                                        <div>
                                            <a href="<?= site_url('product/' . $item['id_product']) ?>" class="fw-semibold text-decoration-none text-dark">
                                                <?= esc($item['name']) ?>
                                            </a>
                                            <div class="small text-muted">Stok tersedia: <?= (int) $item['stock'] ?></div>
                                            <?php if ($item['status'] !== 'tersedia' || (int) $item['stock'] < (int) $item['quantity']): ?>
                                                <span class="badge bg-danger">Periksa ketersediaan stok!</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><?= format_rupiah($item['price']) ?></td>
                                <td>
                                    <form action="<?= site_url('cart/update/' . $item['id_cart_item']) ?>" method="POST" class="d-flex gap-1">
                                        <?= csrf_field() ?>
                                        <input type="number" name="quantity" min="1" max="<?= max(1, (int) $item['stock']) ?>"
                                               value="<?= (int) $item['quantity'] ?>" class="form-control form-control-sm" aria-label="Qty">
                                        <button type="submit" class="btn btn-outline-primary btn-sm" title="Perbarui">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="fw-bold text-primary"><?= format_rupiah($item['subtotal']) ?></td>
                                <td class="text-end">
                                    <form action="<?= site_url('cart/remove/' . $item['id_cart_item']) ?>" method="POST"
                                          onsubmit="return confirm('Hapus item ini dari keranjang?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Harga (<?= count($items) ?> item)</span>
                    <span class="fw-bold fs-5 text-primary"><?= format_rupiah($total) ?></span>
                </div>
                <p class="small text-muted mb-4">Ongkos kirim akan dihitung pada halaman checkout. Harga final divalidasi ulang di server.</p>
                <a href="<?= site_url('checkout') ?>" class="btn btn-primary w-100 py-2 fw-semibold mb-2">
                    Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
                </a>
                <a href="<?= site_url('catalog') ?>" class="btn btn-outline-secondary w-100 btn-sm">
                    Lanjut Belanja
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
