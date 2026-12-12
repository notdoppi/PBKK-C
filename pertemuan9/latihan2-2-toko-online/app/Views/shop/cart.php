<?= $this->extend('layout/shop') ?>
<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
        <span><i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja</span>
        <?php if (! empty($cart)): ?>
            <a href="<?= site_url('cart/clear') ?>" class="btn btn-sm btn-outline-danger">Kosongkan Keranjang</a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if (empty($cart)): ?>
            <p class="text-muted text-center py-4 mb-0">Keranjang belanja masih kosong. <a href="<?= site_url('/') ?>">Mulai belanja sekarang</a>.</p>
        <?php else: ?>
            <form action="<?= site_url('cart/update') ?>" method="post">
                <?= csrf_field() ?>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr><th>Produk</th><th>Harga</th><th width="120">Jumlah</th><th>Subtotal</th><th width="70">Hapus</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $item): ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($item['nama_brg']) ?></td>
                                    <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                    <td><input type="number" name="qty[<?= $item['id_brg'] ?>]" value="<?= $item['qty'] ?>" min="1" max="<?= $item['stok'] ?>" class="form-control form-control-sm"></td>
                                    <td class="fw-bold">Rp <?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?></td>
                                    <td><a href="<?= site_url('cart/remove/' . $item['id_brg']) ?>" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end fs-5">Total Belanja</th>
                                <th colspan="2" class="fs-5 text-primary">Rp <?= number_format($total, 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="d-flex justify-content-between mt-3">
                    <button type="submit" class="btn btn-outline-primary"><i class="fas fa-sync me-1"></i>Update Keranjang</button>
                    <a href="<?= site_url('checkout') ?>" class="btn btn-success btn-lg"><i class="fas fa-credit-card me-1"></i>Lanjut ke Pembayaran</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
