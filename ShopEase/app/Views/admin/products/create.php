<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-primary text-white p-3">
                <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Tambah Produk Baru</h5>
            </div>
            <div class="card-body p-4">
                <form action="<?= site_url('admin/products/store') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Produk</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?= old('name') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="id_category" class="form-label fw-semibold">Kategori</label>
                        <select id="id_category" name="id_category" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id_category'] ?>" <?= old('id_category') == $category['id_category'] ? 'selected' : '' ?>>
                                    <?= esc($category['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Deskripsi</label>
                        <textarea id="description" name="description" class="form-control" rows="4"><?= old('description') ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" id="price" name="price" class="form-control" min="0" step="0.01" value="<?= old('price') ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="stock" class="form-label fw-semibold">Stok</label>
                            <input type="number" id="stock" name="stock" class="form-control" min="0" value="<?= old('stock', 0) ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label fw-semibold">Status Produk</label>
                            <select id="status" name="status" class="form-select">
                                <option value="tersedia" <?= old('status', 'tersedia') === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                <option value="tidak_tersedia" <?= old('status') === 'tidak_tersedia' ? 'selected' : '' ?>>Tidak Tersedia</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="images" class="form-label fw-semibold">Gambar Produk (Bisa Lebih dari 1)</label>
                        <input type="file" id="images" name="images[]" class="form-control"
                               accept="image/jpeg,image/png,image/webp" multiple>
                        <small class="text-muted">Format JPG, PNG, WEBP. Maksimal 2 MB per gambar (maks. 5 file). Gambar pertama otomatis menjadi gambar utama.</small>
                        <div id="imagePreview" class="d-flex flex-wrap gap-2 mt-3"></div>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Produk</button>
                    <a href="<?= site_url('admin/products') ?>" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('images')?.addEventListener('change', function (e) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    Array.from(e.target.files).forEach(file => {
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = ev => {
            const img = document.createElement('img');
            img.src = ev.target.result;
            img.className = 'thumb-preview';
            preview.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
});
</script>
<?= $this->endSection() ?>
