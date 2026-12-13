<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<?php
$oMeta = order_status_meta($order['order_status']);
$pMeta = payment_status_meta($payment['payment_status'] ?? 'unpaid');
$sMeta = shipment_status_meta($shipment['shipment_status'] ?? 'pending');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <a href="<?= site_url('orders') ?>" class="text-decoration-none small">&larr; Kembali ke Riwayat Pesanan</a>
        <h1 class="h3 fw-bold mb-0 mt-1">Pesanan <?= esc($order['order_number']) ?></h1>
        <small class="text-muted">Tanggal: <?= esc(date('d M Y, H:i', strtotime($order['order_date']))) ?> WIB</small>
    </div>
    <div class="d-flex gap-2">
        <span class="badge <?= $pMeta['class'] ?> fs-6 px-3 py-2">Bayar: <?= $pMeta['label'] ?></span>
        <span class="badge <?= $oMeta['class'] ?> fs-6 px-3 py-2">Order: <?= $oMeta['label'] ?></span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Item Pesanan (Snapshot) -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white fw-bold py-3">Rincian Item Pesanan</div>
            <div class="card-body table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Harga Snapshot</th>
                            <th>Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items as $it): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($it['product_name']) ?></td>
                            <td><?= format_rupiah($it['price']) ?></td>
                            <td><?= (int) $it['quantity'] ?></td>
                            <td class="text-end fw-semibold"><?= format_rupiah($it['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end text-muted">Subtotal Produk</td>
                            <td class="text-end"><?= format_rupiah($order['subtotal']) ?></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end text-muted">Ongkos Kirim</td>
                            <td class="text-end"><?= format_rupiah($order['shipping_cost']) ?></td>
                        </tr>
                        <tr class="table-light">
                            <td colspan="3" class="text-end fw-bold fs-5">Total Pembayaran</td>
                            <td class="text-end fw-bold fs-5 text-primary"><?= format_rupiah($order['total']) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Informasi Pengiriman & Tracking -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-truck text-primary me-2"></i>Informasi &amp; Tracking Pengiriman</h5>
                <span class="badge <?= $sMeta['class'] ?>"><?= $sMeta['label'] ?></span>
            </div>
            <div class="row g-3 small">
                <div class="col-md-6">
                    <div class="text-muted">Penerima</div>
                    <div class="fw-semibold"><?= esc($order['recipient_name']) ?> (<?= esc($order['recipient_phone']) ?>)</div>
                    <div class="text-muted mt-2">Alamat Tujuan</div>
                    <div><?= esc($order['shipping_address']) ?></div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">Kurir</div>
                    <div class="fw-semibold"><?= esc($shipment['courier'] ?? 'Belum ditentukan') ?></div>
                    <div class="text-muted mt-2">Nomor Resi</div>
                    <div><code><?= esc($shipment['tracking_number'] ?? '-') ?></code></div>
                    <?php if (! empty($shipment['shipped_at'])): ?>
                        <div class="text-muted mt-2">Dikirim pada: <?= esc(date('d M Y, H:i', strtotime($shipment['shipped_at']))) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($order['order_status'] === 'shipped'): ?>
                <hr>
                <form action="<?= site_url('orders/' . $order['id_order'] . '/confirm-received') ?>" method="POST"
                      onsubmit="return confirm('Konfirmasi bahwa paket pesanan sudah Anda terima dengan baik?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check2-circle me-1"></i> Konfirmasi Pesanan Diterima
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Riwayat Perubahan Status -->
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Log Status Pesanan</h5>
            <?php foreach ($logs as $log): ?>
                <div class="timeline-step">
                    <div class="fw-semibold">
                        <?= esc(order_status_meta($log['new_status'])['label']) ?>
                        <span class="text-muted small fw-normal ms-2"><?= esc(date('d M Y, H:i', strtotime($log['created_at']))) ?></span>
                    </div>
                    <?php if (! empty($log['note'])): ?>
                        <div class="small text-muted"><?= esc($log['note']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Panel Pembayaran Manual -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-credit-card-2-front text-primary me-2"></i>Pembayaran Manual</h5>

            <div class="bg-light rounded-3 p-3 small mb-3">
                <div class="fw-semibold mb-1">Instruksi Transfer:</div>
                <div>Metode: <strong><?= esc($payment['method'] ?? 'Transfer Bank BCA') ?></strong></div>
                <div>Nominal: <strong class="text-primary"><?= format_rupiah($order['total']) ?></strong></div>
                <div class="mt-2 text-muted">
                    BCA: 123-456-7890 a.n. ShopEase Store<br>
                    Mandiri: 140-0012-3456-78 a.n. ShopEase Store
                </div>
            </div>

            <?php if (! empty($payment['payment_status']) && $payment['payment_status'] === 'rejected'): ?>
                <div class="alert alert-danger small">
                    <strong>Bukti pembayaran ditolak:</strong><br>
                    <?= esc($payment['rejection_reason'] ?? 'Silakan unggah ulang bukti transfer yang jelas.') ?>
                </div>
            <?php endif; ?>

            <?php if (! empty($payment['proof_file']) && is_file(FCPATH . 'uploads/payments/' . $payment['proof_file'])): ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Bukti Pembayaran Terunggah:</label>
                    <a href="<?= base_url('uploads/payments/' . esc($payment['proof_file'])) ?>" target="_blank">
                        <img src="<?= base_url('uploads/payments/' . esc($payment['proof_file'])) ?>"
                             class="img-fluid rounded-3 border" alt="Bukti Pembayaran">
                    </a>
                </div>
            <?php endif; ?>

            <?php if (in_array($payment['payment_status'] ?? 'unpaid', ['unpaid', 'rejected'], true) && $order['order_status'] !== 'cancelled'): ?>
                <form method="POST" action="<?= site_url('orders/' . $order['id_order'] . '/upload-payment') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Metode Transfer</label>
                        <select name="method" class="form-select form-select-sm">
                            <option value="Transfer Bank BCA" <?= ($payment['method'] ?? '') === 'Transfer Bank BCA' ? 'selected' : '' ?>>Transfer Bank BCA</option>
                            <option value="Transfer Bank Mandiri" <?= ($payment['method'] ?? '') === 'Transfer Bank Mandiri' ? 'selected' : '' ?>>Transfer Bank Mandiri</option>
                            <option value="Transfer Bank BRI" <?= ($payment['method'] ?? '') === 'Transfer Bank BRI' ? 'selected' : '' ?>>Transfer Bank BRI</option>
                            <option value="QRIS ShopEase" <?= ($payment['method'] ?? '') === 'QRIS ShopEase' ? 'selected' : '' ?>>QRIS ShopEase</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Unggah Bukti Pembayaran</label>
                        <input type="file" name="proof" class="form-control form-control-sm"
                               accept="image/jpeg,image/png,image/webp" required>
                        <small class="text-muted">JPG, PNG, atau WEBP (maks. 2 MB)</small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-cloud-upload me-1"></i> Upload Bukti Pembayaran
                    </button>
                </form>
            <?php elseif (($payment['payment_status'] ?? '') === 'submitted'): ?>
                <div class="alert alert-info small mb-0">
                    <i class="bi bi-hourglass-split me-1"></i> Bukti pembayaran sedang diperiksa oleh Administrator.
                </div>
            <?php elseif (($payment['payment_status'] ?? '') === 'verified'): ?>
                <div class="alert alert-success small mb-0">
                    <i class="bi bi-check-circle-fill me-1"></i> Pembayaran telah diverifikasi pada <?= esc(date('d M Y, H:i', strtotime($payment['verified_at']))) ?>.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
