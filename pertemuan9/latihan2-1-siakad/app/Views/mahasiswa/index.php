<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Mahasiswa</div>
            <div class="card-body">
                <form action="<?= site_url('mahasiswa/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2"><label class="form-label">NIM / NRP</label><input type="text" name="nim" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Telepon</label><input type="text" name="telepon" class="form-control"></div>
                    <div class="row mb-2">
                        <div class="col"><label class="form-label">Tempat Lahir</label><input type="text" name="tempat_lahir" class="form-control"></div>
                        <div class="col"><label class="form-label">Tgl Lahir</label><input type="date" name="tanggal_lahir" class="form-control"></div>
                    </div>
                    <div class="mb-2"><label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select"><option>Laki-laki</option><option>Perempuan</option></select>
                    </div>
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
            <div class="card-header bg-white fw-bold">Daftar Mahasiswa</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>NIM</th><th>Nama Lengkap</th><th>Email</th><th>Prodi</th><th width="70">Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($mahasiswa as $m): ?>
                            <tr>
                                <td><code><?= esc($m['nim']) ?></code></td>
                                <td class="fw-semibold"><?= esc($m['nama_lengkap']) ?></td>
                                <td class="small"><?= esc($m['email']) ?></td>
                                <td class="small"><?= esc($m['nama_prodi']) ?></td>
                                <td><a href="<?= site_url('mahasiswa/delete/' . $m['id_mahasiswa']) ?>" onclick="return confirm('Hapus mahasiswa ini?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
