<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
        <span>Edit Barang</span>
        <a href="<?= site_url('admin/barang') ?>" class="btn btn-sm btn-secondary">Kembali</a>
    </div>
    <div class="card-body">
        <form action="<?= site_url('admin/barang/update/' . $barang['id_brg']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Nama Barang</label><input type="text" name="nama_brg" class="form-control" value="<?= esc($barang['nama_brg']) ?>" required></div>
            <div class="mb-3"><label class="form-label">Kategori</label>
                <select name="kategori" class="form-select">
                    <?php foreach ($kategoriList as $k): ?><option <?= $barang['kategori'] === $k ? 'selected' : '' ?>><?= esc($k) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="row mb-3">
                <div class="col"><label class="form-label">Harga (Rp)</label><input type="number" name="harga" class="form-control" value="<?= esc($barang['harga']) ?>" required></div>
                <div class="col"><label class="form-label">Stok</label><input type="number" name="stok" class="form-control" value="<?= esc($barang['stok']) ?>" required></div>
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar Baru (opsional)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>
            <div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" rows="3" class="form-control" required><?= esc($barang['keterangan']) ?></textarea></div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan Perubahan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
