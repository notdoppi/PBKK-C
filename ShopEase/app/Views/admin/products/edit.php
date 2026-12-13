<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-warning text-dark p-3">
                <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Produk</h5>
            </div>
            <div class="card-body p-4">
                <form action="<?= site_url('admin/products/update/' . $product['id_product']) ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Produk</label>
                        <input type="text" id="name" name="name" class="form-control" value="<?= old('name', $product['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="id_category" class="form-label fw-semibold">Kategori</label>
                        <select id="id_category" name="id_category" class="form-select" required>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id_category'] ?>" <?= (string) old('id_category', (string) $product['id_category']) === (string) $category['id_category'] ? 'selected' : '' ?>>
                                    <?= esc($category['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold">Deskripsi</label>
                        <textarea id="description" name="description" class="form-control" rows="4"><?= old('description', $product['description']) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label fw-semibold">Harga (Rp)</label>
                            <input type="number" id="price" name="price" class="form-control" min="0" step="0.01" value="<?= old('price', $product['price']) ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="stock" class="form-label fw-semibold">Stok</label>
                            <input type="number" id="stock" name="stock" class="form-control" min="0" value="<?= old('stock', $product['stock']) ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="tersedia" <?= old('status', $product['status']) === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                <option value="tidak_tersedia" <?= old('status', $product['status']) === 'tidak_tersedia' ? 'selected' : '' ?>>Tidak Tersedia</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="images" class="form-label fw-semibold">Tambah Gambar Baru</label>
                        <input type="file" id="images" name="images[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
                        <small class="text-muted">Format JPG, PNG, WEBP. Maksimal 2 MB per gambar.</small>
                        <div id="imagePreview" class="d-flex flex-wrap gap-2 mt-3"></div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Produk</button>
                    <a href="<?= site_url('admin/products') ?>" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

    <!-- Tugas 2: Product Image Gallery -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-dark text-white p-3">
                <h5 class="mb-0"><i class="bi bi-images me-2"></i>Galeri Gambar Produk (<?= count($images) ?>)</h5>
            </div>
            <div class="card-body">
                <?php if (empty($images)): ?>
                    <p class="text-muted text-center py-3 mb-0">Belum ada gambar yang diunggah untuk produk ini.</p>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($images as $img): ?>
                            <div class="col-6">
                                <div class="card h-100 border <?= (int) $img['is_primary'] === 1 ? 'border-primary border-2' : '' ?>">
                                    <img src="<?= product_image_url($img['image']) ?>" class="card-img-top" style="height: 120px; object-fit: cover;" alt="Gambar produk">
                                    <div class="card-body p-2 text-center">
                                        <?php if ((int) $img['is_primary'] === 1): ?>
                                            <span class="badge bg-primary mb-2 d-block">Gambar Utama</span>
                                        <?php else: ?>
                                            <form method="POST" action="<?= site_url('admin/products/' . $product['id_product'] . '/images/' . $img['id_image'] . '/primary') ?>" class="mb-1">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-outline-primary btn-sm w-100">Jadikan Utama</button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="POST" action="<?= site_url('admin/products/' . $product['id_product'] . '/images/' . $img['id_image'] . '/delete') ?>"
                                              onsubmit="return confirm('Hapus gambar ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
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
