<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Tahun Akademik</div>
            <div class="card-body">
                <form action="<?= site_url('tahun-akademik/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3"><label class="form-label">Tahun Akademik</label><input type="text" name="tahun_akademik" class="form-control" placeholder="2026/2027" required></div>
                    <div class="mb-3"><label class="form-label">Semester</label>
                        <select name="semester" class="form-select"><option>Ganjil</option><option>Genap</option></select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus me-1"></i>Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Daftar Tahun Akademik</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Tahun Akademik</th><th>Semester</th><th>Status</th><th width="160">Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($tahun as $t): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($t['tahun_akademik']) ?></td>
                                <td><?= esc($t['semester']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $t['status'] === 'Aktif' ? 'success' : 'secondary' ?>"><?= esc($t['status']) ?></span>
                                </td>
                                <td>
                                    <?php if ($t['status'] !== 'Aktif'): ?>
                                        <a href="<?= site_url('tahun-akademik/activate/' . $t['id_thn_akad']) ?>" class="btn btn-sm btn-success">Aktifkan</a>
                                    <?php endif; ?>
                                    <a href="<?= site_url('tahun-akademik/delete/' . $t['id_thn_akad']) ?>" onclick="return confirm('Hapus?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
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
