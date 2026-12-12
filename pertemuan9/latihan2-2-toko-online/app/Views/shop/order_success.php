<?= $this->extend('layout/shop') ?>
<?= $this->section('content') ?>
<div class="card border-0 shadow-sm p-4">
    <div class="text-center mb-4">
        <i class="fas fa-check-circle fa-4x text-success mb-2"></i>
        <h2 class="fw-bold">Pesanan Berhasil Dibuat!</h2>
        <p class="text-muted">Nomor Invoice: <strong>#INV-<?= str_pad((string)$invoice['id'], 4, '0', STR_PAD_LEFT) ?></strong></p>
    </div>
    <div class="row mb-4">
        <div class="col-md-6">
            <p class="mb-1"><strong>Pemesan:</strong> <?= esc($invoice['nama']) ?></p>
            <p class="mb-1"><strong>Alamat:</strong> <?= esc($invoice['alamat']) ?></p>
        </div>
        <div class="col-md-6">
            <p class="mb-1"><strong>Pengiriman:</strong> <?= esc($invoice['jasa_pengiriman']) ?></p>
            <p class="mb-1"><strong>Pembayaran:</strong> <?= esc($invoice['metode_pembayaran']) ?></p>
            <p class="mb-1"><strong>Batas Bayar:</strong> <?= esc($invoice['batas_bayar']) ?></p>
        </div>
    </div>
    <table class="table table-bordered">
        <thead class="table-light"><tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead>
        <tbody>
            <?php $grand = 0; foreach ($items as $it): $sub = $it['jumlah'] * $it['harga']; $grand += $sub; ?>
                <tr>
                    <td><?= esc($it['nama_brg']) ?></td>
                    <td><?= $it['jumlah'] ?></td>
                    <td>Rp <?= number_format($it['harga'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($sub, 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot class="table-light fw-bold">
            <tr><td colspan="3" class="text-end">Total Tagihan</td><td>Rp <?= number_format($grand, 0, ',', '.') ?></td></tr>
        </tfoot>
    </table>
    <div class="text-center mt-3">
        <a href="<?= site_url('/') ?>" class="btn btn-primary">Kembali Belanja</a>
    </div>
</div>
<?= $this->endSection() ?>
