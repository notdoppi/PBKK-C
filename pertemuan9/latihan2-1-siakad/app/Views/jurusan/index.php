<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Jurusan / Fakultas</div>
            <div class="card-body">
                <form action="<?= site_url('jurusan/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Kode Jurusan</label>
                        <input type="text" name="kode_jurusan" class="form-control" placeholder="FTEIC" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Jurusan / Fakultas</label>
                        <input type="text" name="nama_jurusan" class="form-control" placeholder="Fakultas Teknologi Elektro..." required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus me-1"></i>Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Daftar Jurusan / Fakultas</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>No</th><th>Kode</th><th>Nama Jurusan</th><th width="90">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jurusan as $i => $j): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><code><?= esc($j['kode_jurusan']) ?></code></td>
                                <td><?= esc($j['nama_jurusan']) ?></td>
                                <td>
                                    <a href="<?= site_url('jurusan/delete/' . $j['id_jurusan']) ?>" onclick="return confirm('Hapus jurusan ini?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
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
