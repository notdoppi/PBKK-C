<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Operator Toko</h3>
        <p class="text-muted mb-0">Kelola penyiapan pesanan, pengiriman, nomor resi, dan pemantauan stok produk</p>
    </div>
    <a href="<?= site_url('admin/orders') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-receipt-cutoff me-1"></i> Kelola Pesanan
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card p-3 border-start border-primary border-4">
            <div class="text-muted small">Perlu Disiapkan (Processing)</div>
            <div class="fs-3 fw-bold text-primary"><?= $stats['to_process'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card p-3 border-start border-info border-4">
            <div class="text-muted small">Sedang Dikirim (Shipped)</div>
            <div class="fs-3 fw-bold text-info"><?= $stats['shipped'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card p-3 border-start border-success border-4">
            <div class="text-muted small">Selesai (Completed)</div>
            <div class="fs-3 fw-bold text-success"><?= $stats['completed'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card p-3 border-start border-warning border-4">
            <div class="text-muted small">Produk Stok Rendah (&le;5)</div>
            <div class="fs-3 fw-bold text-warning"><?= $stats['low_stock'] ?></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white fw-bold py-3">Antrean Pemenuhan &amp; Pengiriman</div>
            <div class="card-body table-responsive">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Customer</th>
                            <th>Status Order</th>
                            <th>Kurir / Resi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($processingOrders as $ord): ?>
                        <?php $oMeta = order_status_meta($ord['order_status']); ?>
                        <tr>
                            <td><code><?= esc($ord['order_number']) ?></code></td>
                            <td><?= esc($ord['customer_name']) ?></td>
                            <td><span class="badge <?= $oMeta['class'] ?>"><?= $oMeta['label'] ?></span></td>
                            <td class="small">
                                <?= esc($ord['courier'] ?? '-') ?>
                                <?php if (! empty($ord['tracking_number'])): ?>
                                    <div><code><?= esc($ord['tracking_number']) ?></code></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= site_url('admin/orders/' . $ord['id_order']) ?>" class="btn btn-primary btn-sm">Proses</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($processingOrders)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada pesanan yang perlu diproses saat ini.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold">Peringatan Stok Rendah</span>
                <a href="<?= site_url('admin/products?stock_filter=low') ?>" class="btn btn-outline-warning btn-sm">Lihat Semua</a>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($lowStockProducts as $lp): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($lp['name']) ?></td>
                            <td class="small text-muted"><?= esc($lp['category_name']) ?></td>
                            <td class="text-end">
                                <span class="badge <?= (int) $lp['stock'] === 0 ? 'bg-danger' : 'bg-warning text-dark' ?>">
                                    <?= (int) $lp['stock'] ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
