<?= view('admin/_partials/head') ?>
<?= view('admin/_partials/navbar') ?>

<div class="d-flex">
    <?= view('admin/_partials/sidebar') ?>

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <div class="container-fluid p-4 flex-grow-1">
            <?= view('admin/_partials/breadcrumb', ['breadcrumb' => 'Products / Tambah']) ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Produk Baru</span>
                    <a href="<?= site_url('admin/products') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
                </div>
                <div class="card-body">
                    <form action="<?= site_url('admin/products/store') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Produk *</label>
                            <input type="text" name="name" class="form-control" value="<?= old('name') ?>" placeholder="Contoh: Apel Malang" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Harga (Rp) *</label>
                            <input type="number" name="price" class="form-control" value="<?= old('price') ?>" min="1" placeholder="25000" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto Produk (JPG/PNG/WEBP, maks 2MB)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            <div class="form-text">Kosongkan untuk menggunakan gambar default.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi *</label>
                            <textarea name="description" rows="4" class="form-control" placeholder="Deskripsi produk..." required><?= old('description') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i>Simpan Produk</button>
                    </form>
                </div>
            </div>
        </div>
        <?= view('admin/_partials/footer') ?>
    </div>
</div>

<?= view('admin/_partials/modal') ?>
<?= view('admin/_partials/js') ?>
