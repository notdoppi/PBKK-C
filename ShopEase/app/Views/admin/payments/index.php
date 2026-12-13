<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Verifikasi Pembayaran Manual</h3>
        <p class="text-muted mb-0">Periksa bukti transfer customer dan setujui atau tolak pembayaran</p>
    </div>
    <div class="btn-group btn-group-sm">
        <a href="<?= site_url('admin/payments') ?>" class="btn <?= $status === '' ? 'btn-primary' : 'btn-outline-primary' ?>">Semua</a>
        <a href="<?= site_url('admin/payments?status=submitted') ?>" class="btn <?= $status === 'submitted' ? 'btn-primary' : 'btn-outline-primary' ?>">Menunggu</a>
        <a href="<?= site_url('admin/payments?status=verified') ?>" class="btn <?= $status === 'verified' ? 'btn-primary' : 'btn-outline-primary' ?>">Terverifikasi</a>
        <a href="<?= site_url('admin/payments?status=rejected') ?>" class="btn <?= $status === 'rejected' ? 'btn-primary' : 'btn-outline-primary' ?>">Ditolak</a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No. Order</th>
                    <th>Customer</th>
                    <th>Metode &amp; Nominal</th>
                    <th>Bukti Transfer</th>
                    <th>Status</th>
                    <th>Verifikator</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($payments as $pay): ?>
                <?php $pMeta = payment_status_meta($pay['payment_status']); ?>
                <tr>
                    <td>
                        <a href="<?= site_url('admin/orders/' . $pay['id_order']) ?>" class="fw-bold text-decoration-none">
                            <code><?= esc($pay['order_number']) ?></code>
                        </a>
                    </td>
                    <td><?= esc($pay['customer_name']) ?></td>
                    <td>
                        <div class="fw-semibold"><?= format_rupiah($pay['amount']) ?></div>
                        <small class="text-muted"><?= esc($pay['method']) ?></small>
                    </td>
                    <td>
                        <?php if (! empty($pay['proof_file']) && is_file(FCPATH . 'uploads/payments/' . $pay['proof_file'])): ?>
                            <a href="<?= base_url('uploads/payments/' . esc($pay['proof_file'])) ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-image me-1"></i> Lihat Bukti
                            </a>
                        <?php else: ?>
                            <span class="text-muted small">Belum diunggah</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge <?= $pMeta['class'] ?>"><?= $pMeta['label'] ?></span></td>
                    <td class="small">
                        <?= esc($pay['verifier_name'] ?? '-') ?>
                        <?php if (! empty($pay['verified_at'])): ?>
                            <div class="text-muted"><?= esc(date('d M Y H:i', strtotime($pay['verified_at']))) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <?php if ($pay['payment_status'] === 'submitted'): ?>
                            <form method="POST" action="<?= site_url('admin/payments/' . $pay['id_payment'] . '/approve') ?>" class="d-inline"
                                  onsubmit="return confirm('Setujui pembayaran ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-success btn-sm">Approve</button>
                            </form>
                            <form method="POST" action="<?= site_url('admin/payments/' . $pay['id_payment'] . '/reject') ?>" class="d-inline"
                                  onsubmit="return confirm('Tolak bukti pembayaran ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        <?php else: ?>
                            <a href="<?= site_url('admin/orders/' . $pay['id_order']) ?>" class="btn btn-outline-primary btn-sm">Detail</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($payments)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data pembayaran untuk filter ini.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-3">
            <?= $pager->links('default', 'bootstrap_full') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
