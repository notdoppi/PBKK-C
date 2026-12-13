<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-warning text-dark p-3">
                <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Kategori</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?= site_url('admin/categories/update/' . $category['id_category']) ?>">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?= old('name', $category['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Deskripsi</label>
                        <textarea id="description" name="description" class="form-control" rows="3"><?= old('description', $category['description']) ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="is_active" class="form-label fw-semibold">Status</label>
                        <select id="is_active" name="is_active" class="form-select">
                            <option value="1" <?= old('is_active', (string) ($category['is_active'] ?? 1)) === '1' ? 'selected' : '' ?>>Aktif</option>
                            <option value="0" <?= old('is_active', (string) ($category['is_active'] ?? 1)) === '0' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Kategori</button>
                    <a href="<?= site_url('admin/categories') ?>" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
