<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Daftar Invoice Pemesanan</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Invoice</th><th>Nama Pemesan</th><th>Alamat</th><th>Tgl Pesan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($invoices as $inv): ?>
                    <tr>
                        <td><code>#INV-<?= str_pad((string)$inv['id'], 4, '0', STR_PAD_LEFT) ?></code></td>
                        <td class="fw-semibold"><?= esc($inv['nama']) ?></td>
                        <td class="small"><?= esc($inv['alamat']) ?></td>
                        <td class="small"><?= esc($inv['tgl_pesan']) ?></td>
                        <td><span class="badge bg-info"><?= esc($inv['status']) ?></span></td>
                        <td><a href="<?= site_url('admin/invoice/detail/' . $inv['id']) ?>" class="btn btn-sm btn-primary">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
