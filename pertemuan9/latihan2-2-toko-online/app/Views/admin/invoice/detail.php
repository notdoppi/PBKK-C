<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
        <span>Detail Invoice #INV-<?= str_pad((string)$invoice['id'], 4, '0', STR_PAD_LEFT) ?></span>
        <a href="<?= site_url('admin/invoice') ?>" class="btn btn-sm btn-secondary">Kembali</a>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <p class="mb-1"><strong>Pemesan:</strong> <?= esc($invoice['nama']) ?></p>
                <p class="mb-1"><strong>Alamat:</strong> <?= esc($invoice['alamat']) ?></p>
                <p class="mb-1"><strong>Tanggal Pesan:</strong> <?= esc($invoice['tgl_pesan']) ?></p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><strong>Pengiriman:</strong> <?= esc($invoice['jasa_pengiriman']) ?></p>
                <p class="mb-1"><strong>Pembayaran:</strong> <?= esc($invoice['metode_pembayaran']) ?></p>
                <form action="<?= site_url('admin/invoice/status/' . $invoice['id']) ?>" method="post" class="d-flex gap-2 mt-2">
                    <?= csrf_field() ?>
                    <select name="status" class="form-select form-select-sm w-auto">
                        <?php foreach (['Menunggu Pembayaran', 'Diproses', 'Dikirim', 'Selesai'] as $st): ?>
                            <option <?= $invoice['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-sm btn-success">Update Status</button>
                </form>
            </div>
        </div>
        <table class="table table-bordered">
            <thead class="table-light"><tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead>
            <tbody>
                <?php $total = 0; foreach ($items as $it): $sub = $it['jumlah'] * $it['harga']; $total += $sub; ?>
                    <tr>
                        <td><?= esc($it['nama_brg']) ?></td>
                        <td><?= $it['jumlah'] ?></td>
                        <td>Rp <?= number_format($it['harga'], 0, ',', '.') ?></td>
                        <td>Rp <?= number_format($sub, 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr><td colspan="3" class="text-end">Total</td><td>Rp <?= number_format($total, 0, ',', '.') ?></td></tr>
            </tfoot>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
