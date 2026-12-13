<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Administrator</h3>
        <p class="text-muted mb-0">Ringkasan operasional, statistik penjualan, dan aktivitas toko ShopEase</p>
    </div>
    <a href="<?= site_url('admin/reports') ?>" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-bar-chart-line me-1"></i> Lihat Laporan Lengkap
    </a>
</div>

<!-- KPI Cards (Praktikum 11) -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card stat-card p-3 border-start border-primary border-4">
            <div class="text-muted small">Total Produk</div>
            <div class="fs-3 fw-bold"><?= $stats['total_products'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card stat-card p-3 border-start border-info border-4">
            <div class="text-muted small">Total Customer</div>
            <div class="fs-3 fw-bold"><?= $stats['total_customers'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card stat-card p-3 border-start border-dark border-4">
            <div class="text-muted small">Total Pesanan</div>
            <div class="fs-3 fw-bold"><?= $stats['total_orders'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card stat-card p-3 border-start border-success border-4">
            <div class="text-muted small">Total Penjualan</div>
            <div class="fs-6 fw-bold text-success mt-1"><?= format_rupiah($stats['total_sales']) ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card stat-card p-3 border-start border-warning border-4">
            <div class="text-muted small">Order Pending</div>
            <div class="fs-3 fw-bold text-warning"><?= $stats['pending_orders'] ?></div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= site_url('admin/payments?status=submitted') ?>" class="text-decoration-none text-dark">
            <div class="card stat-card p-3 border-start border-danger border-4">
                <div class="text-muted small">Perlu Verifikasi</div>
                <div class="fs-3 fw-bold text-danger"><?= $stats['pending_payments'] ?></div>
            </div>
        </a>
    </div>
</div>

<!-- Chart.js Visualizations -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white fw-bold py-3">Grafik Penjualan Harian (Order Terverifikasi)</div>
            <div class="card-body">
                <canvas id="dailySalesChart" height="110"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white fw-bold py-3">Distribusi Status Pesanan</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="statusDistChart" height="220"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Produk Terlaris & Transaksi Terbaru -->
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white fw-bold py-3">Produk Terlaris</div>
            <div class="card-body table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Terjual</th>
                            <th class="text-end">Omzet</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($topProducts as $tp): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($tp['product_name']) ?></td>
                            <td class="text-center"><span class="badge bg-primary"><?= (int) $tp['total_qty'] ?></span></td>
                            <td class="text-end"><?= format_rupiah($tp['total_revenue']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($topProducts)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data penjualan.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="fw-bold">Transaksi Terbaru</span>
                <a href="<?= site_url('admin/orders') ?>" class="btn btn-outline-primary btn-sm">Semua Pesanan</a>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Order</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Bayar</th>
                            <th>Order</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentOrders as $ro): ?>
                        <?php
                        $oMeta = order_status_meta($ro['order_status']);
                        $pMeta = payment_status_meta($ro['payment_status'] ?? 'unpaid');
                        ?>
                        <tr>
                            <td>
                                <a href="<?= site_url('admin/orders/' . $ro['id_order']) ?>" class="fw-semibold text-decoration-none">
                                    <code><?= esc($ro['order_number']) ?></code>
                                </a>
                            </td>
                            <td><?= esc($ro['customer_name']) ?></td>
                            <td class="fw-semibold"><?= format_rupiah($ro['total']) ?></td>
                            <td><span class="badge <?= $pMeta['class'] ?>"><?= $pMeta['label'] ?></span></td>
                            <td><span class="badge <?= $oMeta['class'] ?>"><?= $oMeta['label'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const dailyData = <?= json_encode($dailySales) ?>;
const statusData = <?= json_encode($statusDist) ?>;

const salesCtx = document.getElementById('dailySalesChart');
if (salesCtx) {
    new Chart(salesCtx, {
        type: 'bar',
        data: {
            labels: dailyData.map(d => d.tanggal),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: dailyData.map(d => Number(d.penjualan)),
                backgroundColor: 'rgba(37, 99, 235, 0.75)',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
}

const statusCtx = document.getElementById('statusDistChart');
if (statusCtx) {
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusData.map(s => s.order_status.replace('_', ' ')),
            datasets: [{
                data: statusData.map(s => Number(s.jumlah)),
                backgroundColor: ['#f59e0b', '#06b6d4', '#2563eb', '#4f46e5', '#16a34a', '#dc2626']
            }]
        },
        options: { responsive: true }
    });
}
</script>
<?= $this->endSection() ?>
