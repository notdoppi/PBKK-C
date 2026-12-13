<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Manajemen Kategori</h3>
        <p class="text-muted mb-0">Kelola kategori produk toko ShopEase</p>
    </div>
    <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </a>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Produk</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($categories as $i => $item): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="fw-semibold"><?= esc($item['name']) ?></td>
                    <td><code><?= esc($item['slug']) ?></code></td>
                    <td class="text-muted small"><?= esc($item['description'] ?? '-') ?></td>
                    <td><span class="badge bg-primary-subtle text-primary"><?= (int) $item['product_count'] ?> produk</span></td>
                    <td>
                        <?php if ((int) ($item['is_active'] ?? 1) === 1): ?>
                            <span class="badge bg-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a href="<?= site_url('admin/categories/edit/' . $item['id_category']) ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form method="POST" action="<?= site_url('admin/categories/delete/' . $item['id_category']) ?>"
                              class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($categories)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data kategori.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
