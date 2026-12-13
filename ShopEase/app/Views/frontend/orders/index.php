<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0"><i class="bi bi-receipt text-primary me-2"></i>Riwayat Pesanan Saya</h1>
        <p class="text-muted mb-0">Pantau status pembayaran dan pengiriman seluruh transaksi Anda</p>
    </div>
    <a href="<?= site_url('catalog') ?>" class="btn btn-primary btn-sm">Belanja Lagi</a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status Pembayaran</th>
                    <th>Status Pesanan</th>
                    <th>Pengiriman</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $ord): ?>
                <?php
                $oMeta = order_status_meta($ord['order_status']);
                $pMeta = payment_status_meta($ord['payment_status'] ?? 'unpaid');
                ?>
                <tr>
                    <td class="fw-bold"><code><?= esc($ord['order_number']) ?></code></td>
                    <td class="small"><?= esc(date('d M Y, H:i', strtotime($ord['order_date']))) ?></td>
                    <td class="fw-semibold text-primary"><?= format_rupiah($ord['total']) ?></td>
                    <td><span class="badge <?= $pMeta['class'] ?>"><?= $pMeta['label'] ?></span></td>
                    <td><span class="badge <?= $oMeta['class'] ?>"><?= $oMeta['label'] ?></span></td>
                    <td class="small">
                        <?php if (! empty($ord['courier'])): ?>
                            <div><?= esc($ord['courier']) ?></div>
                            <?php if (! empty($ord['tracking_number'])): ?>
                                <code><?= esc($ord['tracking_number']) ?></code>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a href="<?= site_url('orders/' . $ord['id_order']) ?>" class="btn btn-outline-primary btn-sm">
                            Detail &amp; Lacak
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?>
                <tr><td colspan="7" class="text-center text-muted py-5">Anda belum memiliki riwayat pesanan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-3">
            <?= $pager->links('default', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
