<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Barang Baru</div>
            <div class="card-body">
                <form action="<?= site_url('admin/barang/store') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-2"><label class="form-label">Nama Barang</label><input type="text" name="nama_brg" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select">
                            <?php foreach ($kategoriList as $k): ?><option><?= esc($k) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row mb-2">
                        <div class="col"><label class="form-label">Harga (Rp)</label><input type="number" name="harga" class="form-control" min="1" required></div>
                        <div class="col"><label class="form-label">Stok</label><input type="number" name="stok" class="form-control" min="0" required></div>
                    </div>
                    <div class="mb-2"><label class="form-label">Gambar</label><input type="file" name="gambar" class="form-control" accept="image/*"></div>
                    <div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" rows="3" class="form-control" required></textarea></div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus me-1"></i>Simpan Barang</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Daftar Barang</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Foto</th><th>Nama Barang</th><th>Kategori</th><th>Harga</th><th>Stok</th><th width="130">Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($barang as $b): ?>
                            <tr>
                                <td><img src="<?= base_url('uploads/barang/' . esc($b['gambar'])) ?>" width="56" height="42" class="rounded object-fit-cover" alt=""></td>
                                <td class="fw-semibold"><?= esc($b['nama_brg']) ?></td>
                                <td class="small"><?= esc($b['kategori']) ?></td>
                                <td>Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
                                <td><?= $b['stok'] ?></td>
                                <td>
                                    <a href="<?= site_url('admin/barang/edit/' . $b['id_brg']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    <a href="<?= site_url('admin/barang/delete/' . $b['id_brg']) ?>" onclick="return confirm('Hapus barang ini?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
