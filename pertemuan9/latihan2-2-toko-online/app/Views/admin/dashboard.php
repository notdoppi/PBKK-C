<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><div class="small text-muted fw-bold">TOTAL BARANG</div><div class="h3 fw-bold text-primary mb-0"><?= $totalBarang ?></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><div class="small text-muted fw-bold">TOTAL INVOICE</div><div class="h3 fw-bold text-success mb-0"><?= $totalInvoice ?></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><div class="small text-muted fw-bold">TOTAL PENDAPATAN</div><div class="h4 fw-bold text-warning mb-0">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm p-3"><div class="small text-muted fw-bold">PENGGUNA</div><div class="h3 fw-bold text-info mb-0"><?= $totalUsers ?></div></div></div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
        <span>Pesanan / Invoice Terbaru</span>
        <a href="<?= site_url('admin/invoice') ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>ID</th><th>Pemesan</th><th>Pengiriman</th><th>Pembayaran</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($recentInvoices as $inv): ?>
                    <tr>
                        <td><code>#INV-<?= str_pad((string)$inv['id'], 4, '0', STR_PAD_LEFT) ?></code></td>
                        <td class="fw-semibold"><?= esc($inv['nama']) ?></td>
                        <td class="small"><?= esc($inv['jasa_pengiriman']) ?></td>
                        <td class="small"><?= esc($inv['metode_pembayaran']) ?></td>
                        <td><span class="badge bg-info"><?= esc($inv['status']) ?></span></td>
                        <td><a href="<?= site_url('admin/invoice/detail/' . $inv['id']) ?>" class="btn btn-sm btn-outline-primary">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
