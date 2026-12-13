<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$role  = session()->get('role');
$oMeta = order_status_meta($order['order_status']);
$pMeta = payment_status_meta($payment['payment_status'] ?? 'unpaid');
$sMeta = shipment_status_meta($shipment['shipment_status'] ?? 'pending');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <a href="<?= site_url('admin/orders') ?>" class="text-decoration-none small">&larr; Kembali ke Daftar Pesanan</a>
        <h3 class="fw-bold mb-0 mt-1">Detail Pesanan <?= esc($order['order_number']) ?></h3>
        <small class="text-muted">Customer: <?= esc($order['customer_name']) ?> (<?= esc($order['customer_email']) ?>)</small>
    </div>
    <div class="d-flex gap-2">
        <span class="badge <?= $pMeta['class'] ?> fs-6 px-3 py-2">Bayar: <?= $pMeta['label'] ?></span>
        <span class="badge <?= $oMeta['class'] ?> fs-6 px-3 py-2">Order: <?= $oMeta['label'] ?></span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <!-- Rincian Item -->
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-header bg-white fw-bold py-3">Item Pesanan (Snapshot Harga)</div>
            <div class="card-body table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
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
                            <td class="text-end"><?= format_rupiah($it['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end text-muted">Subtotal</td>
                            <td class="text-end"><?= format_rupiah($order['subtotal']) ?></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end text-muted">Ongkos Kirim</td>
                            <td class="text-end"><?= format_rupiah($order['shipping_cost']) ?></td>
                        </tr>
                        <tr class="table-light">
                            <td colspan="3" class="text-end fw-bold">Total</td>
                            <td class="text-end fw-bold text-primary"><?= format_rupiah($order['total']) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Alamat & Catatan -->
        <div class="card border-0 shadow-sm rounded-3 mb-4 p-4">
            <h6 class="fw-bold">Tujuan Pengiriman</h6>
            <p class="mb-1"><strong><?= esc($order['recipient_name']) ?></strong> &bull; <?= esc($order['recipient_phone']) ?></p>
            <p class="text-muted mb-2"><?= esc($order['shipping_address']) ?></p>
            <?php if (! empty($order['notes'])): ?>
                <div class="alert alert-light border small mb-0"><strong>Catatan:</strong> <?= esc($order['notes']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Log Status -->
        <div class="card border-0 shadow-sm rounded-3 p-4">
            <h6 class="fw-bold mb-3">Riwayat Perubahan Status (Audit Trail)</h6>
            <?php foreach ($logs as $log): ?>
                <div class="timeline-step">
                    <div class="fw-semibold small">
                        <?= esc(order_status_meta($log['new_status'])['label']) ?>
                        <span class="text-muted fw-normal">oleh <?= esc($log['actor_name'] ?? 'Sistem') ?> &bull; <?= esc(date('d M Y H:i', strtotime($log['created_at']))) ?></span>
                    </div>
                    <?php if (! empty($log['note'])): ?>
                        <div class="small text-muted"><?= esc($log['note']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="col-lg-5">
        <!-- Verifikasi Pembayaran (Khusus Admin - BR-007) -->
        <div class="card border-0 shadow-sm rounded-3 mb-4 p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-credit-card-2-front text-primary me-2"></i>Pembayaran</h5>
            <div class="small mb-3">
                <div>Metode: <strong><?= esc($payment['method'] ?? '-') ?></strong></div>
                <div>Nominal: <strong><?= format_rupiah($payment['amount'] ?? $order['total']) ?></strong></div>
                <div>Status: <span class="badge <?= $pMeta['class'] ?>"><?= $pMeta['label'] ?></span></div>
            </div>

            <?php if (! empty($payment['proof_file']) && is_file(FCPATH . 'uploads/payments/' . $payment['proof_file'])): ?>
                <a href="<?= base_url('uploads/payments/' . esc($payment['proof_file'])) ?>" target="_blank" class="d-block mb-3">
                    <img src="<?= base_url('uploads/payments/' . esc($payment['proof_file'])) ?>" class="img-fluid rounded border" alt="Bukti Bayar">
                </a>
            <?php else: ?>
                <div class="alert alert-secondary small">Belum ada bukti pembayaran yang diunggah customer.</div>
            <?php endif; ?>

            <?php if ($role === 'admin' && ($payment['payment_status'] ?? '') === 'submitted'): ?>
                <div class="d-grid gap-2">
                    <form method="POST" action="<?= site_url('admin/payments/' . $payment['id_payment'] . '/approve') ?>"
                          onsubmit="return confirm('Setujui pembayaran ini?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-1"></i> Setujui Pembayaran
                        </button>
                    </form>

                    <form method="POST" action="<?= site_url('admin/payments/' . $payment['id_payment'] . '/reject') ?>">
                        <?= csrf_field() ?>
                        <div class="input-group input-group-sm">
                            <input type="text" name="rejection_reason" class="form-control" placeholder="Alasan penolakan (opsional)">
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Tolak bukti pembayaran ini?')">Tolak</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

            <?php if ($role === 'admin' && in_array($order['order_status'], ['pending_payment', 'waiting_verification'], true)): ?>
                <hr>
                <form method="POST" action="<?= site_url('admin/orders/' . $order['id_order'] . '/cancel') ?>"
                      onsubmit="return confirm('Batalkan pesanan ini dan kembalikan stok produk?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-x-octagon me-1"></i> Batalkan Pesanan (Kembalikan Stok)
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Manajemen Pengiriman (Admin & Operator) -->
        <div class="card border-0 shadow-sm rounded-3 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-truck text-primary me-2"></i>Pengiriman &amp; Resi</h5>
                <span class="badge <?= $sMeta['class'] ?>"><?= $sMeta['label'] ?></span>
            </div>

            <?php if (($payment['payment_status'] ?? '') !== 'verified'): ?>
                <div class="alert alert-warning small mb-0">
                    Pengiriman baru dapat diproses setelah pembayaran diverifikasi oleh Administrator.
                </div>
            <?php else: ?>
                <form method="POST" action="<?= site_url('admin/orders/' . $order['id_order'] . '/shipment') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kurir Ekspedisi</label>
                        <input type="text" name="courier" class="form-control"
                               value="<?= old('courier', $shipment['courier'] ?? '') ?>"
                               placeholder="Contoh: JNE Reguler, J&T, SiCepat">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nomor Resi</label>
                        <input type="text" name="tracking_number" class="form-control"
                               value="<?= old('tracking_number', $shipment['tracking_number'] ?? '') ?>"
                               placeholder="Masukkan nomor resi pengiriman">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status Pengiriman</label>
                        <select name="shipment_status" class="form-select">
                            <option value="pending" <?= ($shipment['shipment_status'] ?? '') === 'pending' ? 'selected' : '' ?>>Belum Dikemas</option>
                            <option value="packed" <?= ($shipment['shipment_status'] ?? '') === 'packed' ? 'selected' : '' ?>>Sedang Dikemas (Processing)</option>
                            <option value="shipped" <?= ($shipment['shipment_status'] ?? '') === 'shipped' ? 'selected' : '' ?>>Dalam Pengiriman (Shipped)</option>
                            <option value="delivered" <?= ($shipment['shipment_status'] ?? '') === 'delivered' ? 'selected' : '' ?>>Diterima / Selesai (Completed)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save me-1"></i> Simpan Update Pengiriman
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
