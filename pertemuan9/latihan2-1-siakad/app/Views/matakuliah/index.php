<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Mata Kuliah</div>
            <div class="card-body">
                <form action="<?= site_url('matakuliah/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2"><label class="form-label">Kode MK</label><input type="text" name="kode_matakuliah" class="form-control" placeholder="EF234505" required></div>
                    <div class="mb-2"><label class="form-label">Nama Mata Kuliah</label><input type="text" name="nama_matakuliah" class="form-control" required></div>
                    <div class="row mb-2">
                        <div class="col"><label class="form-label">SKS</label><input type="number" name="sks" class="form-control" value="3" min="1" max="6" required></div>
                        <div class="col"><label class="form-label">Semester</label><input type="number" name="semester" class="form-control" value="5" min="1" max="8" required></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Program Studi</label>
                        <select name="id_prodi" class="form-select" required>
                            <?php foreach ($prodi as $p): ?>
                                <option value="<?= $p['id_prodi'] ?>"><?= esc($p['nama_prodi']) ?></option>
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
            <div class="card-header bg-white fw-bold">Daftar Mata Kuliah</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Sem</th><th>Prodi</th><th width="70">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($matakuliah as $m): ?>
                            <tr>
                                <td><code><?= esc($m['kode_matakuliah']) ?></code></td>
                                <td class="fw-semibold"><?= esc($m['nama_matakuliah']) ?></td>
                                <td><?= esc($m['sks']) ?></td>
                                <td><?= esc($m['semester']) ?></td>
                                <td class="small"><?= esc($m['nama_prodi']) ?></td>
                                <td><a href="<?= site_url('matakuliah/delete/' . $m['id_matakuliah']) ?>" onclick="return confirm('Hapus MK ini?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
