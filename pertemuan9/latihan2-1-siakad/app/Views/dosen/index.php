<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Dosen</div>
            <div class="card-body">
                <form action="<?= site_url('dosen/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2"><label class="form-label">NIDN</label><input type="text" name="nidn" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Nama Dosen</label><input type="text" name="nama_dosen" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select"><option>Laki-laki</option><option>Perempuan</option></select>
                    </div>
                    <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Telepon</label><input type="text" name="telp" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Alamat</label><textarea name="alamat" rows="2" class="form-control"></textarea></div>
                    <div class="mb-3"><label class="form-label">Program Studi</label>
                        <select name="id_prodi" class="form-select" required>
                            <?php foreach ($prodi as $p): ?><option value="<?= $p['id_prodi'] ?>"><?= esc($p['nama_prodi']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus me-1"></i>Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Daftar Dosen</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>NIDN</th><th>Nama</th><th>Email / Telp</th><th>Prodi</th><th width="70">Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($dosen as $d): ?>
                            <tr>
                                <td><code><?= esc($d['nidn']) ?></code></td>
                                <td class="fw-semibold"><?= esc($d['nama_dosen']) ?></td>
                                <td class="small"><?= esc($d['email']) ?><br><?= esc($d['telp']) ?></td>
                                <td class="small"><?= esc($d['nama_prodi']) ?></td>
                                <td><a href="<?= site_url('dosen/delete/' . $d['id_dosen']) ?>" onclick="return confirm('Hapus dosen ini?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
