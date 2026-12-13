<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Laporan Penjualan</h3>
        <p class="text-muted mb-0">Rekap transaksi berdasarkan periode tanggal dan status pesanan</p>
    </div>
    <a href="<?= site_url('admin/reports?start_date=' . urlencode($startDate) . '&end_date=' . urlencode($endDate) . '&status=' . urlencode($status) . '&export=csv') ?>"
       class="btn btn-success btn-sm">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
    </a>
</div>

<!-- Filter Periode -->
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
        <form method="GET" action="<?= site_url('admin/reports') ?>" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="<?= esc($startDate) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="<?= esc($endDate) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Status Pesanan</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <?php foreach (['pending_payment', 'waiting_verification', 'processing', 'shipped', 'completed', 'cancelled'] as $st): ?>
                        <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>>
                            <?= esc(order_status_meta($st)['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<!-- KPI Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">Total Order Periode</div>
            <div class="fs-3 fw-bold"><?= $totalOrders ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">Order Terverifikasi</div>
            <div class="fs-3 fw-bold text-primary"><?= $validOrderCount ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">Total Omzet Valid</div>
            <div class="fs-4 fw-bold text-success"><?= format_rupiah($validRevenue) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-3">
            <div class="text-muted small">Rata-Rata Transaksi</div>
            <div class="fs-5 fw-bold"><?= format_rupiah($avgOrderValue) ?></div>
        </div>
    </div>
</div>

<!-- Chart & Table -->
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-white fw-bold py-3">Tren Penjualan Harian</div>
    <div class="card-body">
        <canvas id="reportChart" height="80"></canvas>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white fw-bold py-3">Rincian Transaksi</div>
    <div class="card-body table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Order</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Status Bayar</th>
                    <th>Status Order</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <?php
                $oMeta = order_status_meta($o['order_status']);
                $pMeta = payment_status_meta($o['payment_status'] ?? 'unpaid');
                ?>
                <tr>
                    <td><a href="<?= site_url('admin/orders/' . $o['id_order']) ?>"><code><?= esc($o['order_number']) ?></code></a></td>
                    <td class="small"><?= esc(date('d M Y H:i', strtotime($o['order_date']))) ?></td>
                    <td><?= esc($o['customer_name']) ?></td>
                    <td><span class="badge <?= $pMeta['class'] ?>"><?= $pMeta['label'] ?></span></td>
                    <td><span class="badge <?= $oMeta['class'] ?>"><?= $oMeta['label'] ?></span></td>
                    <td class="text-end fw-semibold"><?= format_rupiah($o['total']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi pada periode yang dipilih.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const dailyMap = <?= json_encode($dailyMap) ?>;
const ctx = document.getElementById('reportChart');
if (ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: Object.keys(dailyMap),
            datasets: [{
                label: 'Penjualan Valid (Rp)',
                data: Object.values(dailyMap),
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.15)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
}
</script>
<?= $this->endSection() ?>
