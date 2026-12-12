<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Program Studi</div>
            <div class="card-body">
                <form action="<?= site_url('prodi/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Kode Prodi</label>
                        <input type="text" name="kode_prodi" class="form-control" placeholder="IF" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Program Studi</label>
                        <input type="text" name="nama_prodi" class="form-control" placeholder="Teknik Informatika" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jurusan / Fakultas</label>
                        <select name="id_jurusan" class="form-select" required>
                            <?php foreach ($jurusan as $j): ?>
                                <option value="<?= $j['id_jurusan'] ?>"><?= esc($j['kode_jurusan'] . ' - ' . $j['nama_jurusan']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus me-1"></i>Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Daftar Program Studi</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>No</th><th>Kode</th><th>Program Studi</th><th>Jurusan</th><th width="80">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prodi as $i => $p): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><code><?= esc($p['kode_prodi']) ?></code></td>
                                <td class="fw-semibold"><?= esc($p['nama_prodi']) ?></td>
                                <td class="small"><?= esc($p['nama_jurusan']) ?></td>
                                <td><a href="<?= site_url('prodi/delete/' . $p['id_prodi']) ?>" onclick="return confirm('Hapus prodi ini?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
