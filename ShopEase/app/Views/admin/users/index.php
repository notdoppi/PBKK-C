<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h3 class="fw-bold mb-0">Manajemen Pengguna &amp; Role</h3>
    <p class="text-muted mb-0">Kelola hak akses (Customer, Operator, Administrator) secara aman melalui panel admin</p>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nama &amp; Email</th>
                    <th>Telepon</th>
                    <th>Terdaftar</th>
                    <th>Role &amp; Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td>#<?= (int) $u['id_user'] ?></td>
                    <td>
                        <div class="fw-semibold"><?= esc($u['name']) ?></div>
                        <small class="text-muted"><?= esc($u['email']) ?></small>
                    </td>
                    <td class="small"><?= esc($u['phone'] ?? '-') ?></td>
                    <td class="small"><?= esc($u['created_at'] ? date('d M Y', strtotime($u['created_at'])) : '-') ?></td>
                    <td>
                        <?php if ((int) $u['id_user'] === (int) session()->get('user_id')): ?>
                            <span class="badge bg-primary text-uppercase"><?= esc($u['role']) ?></span>
                            <span class="badge bg-success">Aktif (Anda)</span>
                        <?php else: ?>
                            <form method="POST" action="<?= site_url('admin/users/' . $u['id_user'] . '/role') ?>" class="d-flex flex-wrap gap-2 align-items-center">
                                <?= csrf_field() ?>
                                <select name="role" class="form-select form-select-sm" style="width: 130px;">
                                    <option value="customer" <?= $u['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
                                    <option value="operator" <?= $u['role'] === 'operator' ? 'selected' : '' ?>>Operator</option>
                                    <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                                <select name="is_active" class="form-select form-select-sm" style="width: 110px;">
                                    <option value="1" <?= (int) $u['is_active'] === 1 ? 'selected' : '' ?>>Aktif</option>
                                    <option value="0" <?= (int) $u['is_active'] === 0 ? 'selected' : '' ?>>Nonaktif</option>
                                </select>
                                <button type="submit" class="btn btn-outline-primary btn-sm">Simpan</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
