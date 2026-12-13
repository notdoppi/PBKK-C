<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Manajemen Pesanan &amp; Pengiriman</h3>
        <p class="text-muted mb-0">Pantau pesanan customer, proses pemenuhan, dan perbarui data pengiriman/resi</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <form method="GET" action="<?= site_url('admin/orders') ?>" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Cari Nomor Order / Customer</label>
                <input type="text" name="q" class="form-control" value="<?= esc($filters['q']) ?>" placeholder="SE-... atau nama customer">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Status Pesanan</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $st): ?>
                        <option value="<?= $st ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>>
                            <?= esc(order_status_meta($st)['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="<?= site_url('admin/orders') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No. Pesanan</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status Order</th>
                    <th>Pengiriman</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $ord): ?>
                <?php
                $oMeta = order_status_meta($ord['order_status']);
                $pMeta = payment_status_meta($ord['payment_status'] ?? 'unpaid');
                $sMeta = shipment_status_meta($ord['shipment_status'] ?? 'pending');
                ?>
                <tr>
                    <td class="fw-bold"><code><?= esc($ord['order_number']) ?></code></td>
                    <td class="small"><?= esc(date('d M Y H:i', strtotime($ord['order_date']))) ?></td>
                    <td>
                        <div class="fw-semibold"><?= esc($ord['customer_name']) ?></div>
                        <small class="text-muted"><?= esc($ord['customer_email']) ?></small>
                    </td>
                    <td class="fw-semibold"><?= format_rupiah($ord['total']) ?></td>
                    <td><span class="badge <?= $pMeta['class'] ?>"><?= $pMeta['label'] ?></span></td>
                    <td><span class="badge <?= $oMeta['class'] ?>"><?= $oMeta['label'] ?></span></td>
                    <td class="small">
                        <span class="badge <?= $sMeta['class'] ?>"><?= $sMeta['label'] ?></span>
                        <?php if (! empty($ord['tracking_number'])): ?>
                            <div><code><?= esc($ord['tracking_number']) ?></code></div>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a href="<?= site_url('admin/orders/' . $ord['id_order']) ?>" class="btn btn-primary btn-sm">
                            Kelola
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data pesanan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-3">
            <?= $pager->links('default', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
