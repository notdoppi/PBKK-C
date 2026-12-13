<?= $this->extend('layouts/frontend') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0">Dashboard & Profil Customer</h1>
        <p class="text-muted mb-0">Kelola informasi akun, buku alamat, dan pantau aktivitas pesanan Anda</p>
    </div>
    <a href="<?= site_url('orders') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-receipt me-1"></i> Semua Pesanan (<?= $totalOrders ?>)
    </a>
</div>

<div class="row g-4">
    <!-- Profil -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-person-badge text-primary me-2"></i>Profil Akun</h5>
            <form action="<?= site_url('account/profile') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="<?= old('name', $user['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" class="form-control" value="<?= esc($user['email']) ?>" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control" value="<?= old('phone', $user['phone']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Alamat Ringkas</label>
                    <textarea name="address" class="form-control" rows="2"><?= old('address', $user['address']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
            </form>
        </div>

        <!-- Ringkasan Pesanan Terakhir -->
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-2"></i>Pesanan Terakhir</h5>
            <?php if (empty($recentOrders)): ?>
                <p class="text-muted small mb-0">Anda belum memiliki transaksi pesanan.</p>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($recentOrders as $ord): ?>
                        <?php $meta = order_status_meta($ord['order_status']); ?>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <a href="<?= site_url('orders/' . $ord['id_order']) ?>" class="fw-semibold text-decoration-none">
                                    <?= esc($ord['order_number']) ?>
                                </a>
                                <div class="small text-muted"><?= format_rupiah($ord['total']) ?></div>
                            </div>
                            <span class="badge <?= $meta['class'] ?>"><?= $meta['label'] ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <!-- Buku Alamat -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt text-primary me-2"></i>Daftar Alamat Pengiriman</h5>
            <?php if (empty($addresses)): ?>
                <p class="text-muted small">Belum ada alamat pengiriman tersimpan.</p>
            <?php else: ?>
                <?php foreach ($addresses as $addr): ?>
                    <div class="border rounded-3 p-3 mb-2 d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-semibold">
                                <?= esc($addr['recipient_name']) ?>
                                <?php if ((int) $addr['is_default'] === 1): ?>
                                    <span class="badge bg-primary-subtle text-primary ms-1">Utama</span>
                                <?php endif; ?>
                            </div>
                            <div class="small text-muted"><?= esc($addr['phone']) ?></div>
                            <div class="small"><?= esc($addr['address']) ?>, <?= esc($addr['city']) ?>, <?= esc($addr['province']) ?> <?= esc($addr['postal_code']) ?></div>
                        </div>
                        <form action="<?= site_url('account/addresses/delete/' . $addr['id_address']) ?>" method="POST"
                              onsubmit="return confirm('Hapus alamat ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <hr class="my-4">
            <h6 class="fw-bold mb-3">Tambah Alamat Baru</h6>
            <form action="<?= site_url('account/addresses') ?>" method="POST" class="row g-2">
                <?= csrf_field() ?>
                <div class="col-md-6">
                    <input type="text" name="recipient_name" class="form-control form-control-sm" placeholder="Nama Penerima" required>
                </div>
                <div class="col-md-6">
                    <input type="text" name="phone" class="form-control form-control-sm" placeholder="No. Telepon" required>
                </div>
                <div class="col-12">
                    <textarea name="address" class="form-control form-control-sm" rows="2" placeholder="Alamat lengkap" required></textarea>
                </div>
                <div class="col-md-4">
                    <input type="text" name="city" class="form-control form-control-sm" placeholder="Kota" required>
                </div>
                <div class="col-md-5">
                    <input type="text" name="province" class="form-control form-control-sm" placeholder="Provinsi" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="postal_code" class="form-control form-control-sm" placeholder="Kode Pos" required>
                </div>
                <div class="col-12 d-flex justify-content-between align-items-center mt-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_default" value="1" id="addrDefault">
                        <label class="form-check-label small" for="addrDefault">Jadikan alamat utama</label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
