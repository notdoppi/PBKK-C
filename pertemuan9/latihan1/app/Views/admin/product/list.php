<?= view('admin/_partials/head') ?>
<?= view('admin/_partials/navbar') ?>

<div class="d-flex">
    <?= view('admin/_partials/sidebar') ?>

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <div class="container-fluid p-4 flex-grow-1">
            <?= view('admin/_partials/breadcrumb', ['breadcrumb' => 'Products']) ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="fas fa-boxes me-2"></i>Data Produk (CRUD &amp; File Upload)</span>
                    <a href="<?= site_url('admin/products/add') ?>" class="btn btn-success btn-sm"><i class="fas fa-plus me-1"></i>Tambah Produk</a>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Foto</th>
                                <th>Deskripsi</th>
                                <th width="160">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($products)): ?>
                                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data produk.</td></tr>
                            <?php else: ?>
                                <?php foreach ($products as $p): ?>
                                    <tr>
                                        <td><code><?= esc($p['product_id']) ?></code></td>
                                        <td class="fw-semibold"><?= esc($p['name']) ?></td>
                                        <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                                        <td>
                                            <img src="<?= base_url('upload/product/' . esc($p['image'])) ?>" width="64" height="48" class="rounded border object-fit-cover" alt="<?= esc($p['name']) ?>">
                                        </td>
                                        <td class="small"><?= esc($p['description']) ?></td>
                                        <td>
                                            <a href="<?= site_url('admin/products/edit/' . $p['product_id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                                            <button type="button" onclick="deleteConfirm('<?= site_url('admin/products/delete/' . $p['product_id']) ?>')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?= view('admin/_partials/footer') ?>
    </div>
</div>

<?= view('admin/_partials/modal') ?>
<?= view('admin/_partials/js') ?>
