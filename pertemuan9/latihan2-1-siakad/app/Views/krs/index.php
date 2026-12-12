<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="get" action="<?= site_url('krs') ?>" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-semibold">Mahasiswa</label>
                <select name="nim" class="form-select">
                    <?php foreach ($mhsList as $m): ?>
                        <option value="<?= esc($m['nim']) ?>" <?= $m['nim'] === $selectedNim ? 'selected' : '' ?>><?= esc($m['nim'] . ' — ' . $m['nama_lengkap']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-semibold">Tahun Akademik</label>
                <select name="id_thn_akad" class="form-select">
                    <?php foreach ($thnList as $t): ?>
                        <option value="<?= $t['id_thn_akad'] ?>" <?= (int)$t['id_thn_akad'] === $selectedThn ? 'selected' : '' ?>><?= esc($t['tahun_akademik'] . ' (' . $t['semester'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Tampilkan</button></div>
        </form>
    </div>
</div>

<?php if ($mahasiswa): ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Tambah Mata Kuliah ke KRS</div>
            <div class="card-body">
                <form action="<?= site_url('krs/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="nim" value="<?= esc($selectedNim) ?>">
                    <input type="hidden" name="id_thn_akad" value="<?= esc($selectedThn) ?>">
                    <div class="mb-3">
                        <label class="form-label">Pilih Mata Kuliah</label>
                        <select name="id_matakuliah" class="form-select" required>
                            <?php foreach ($matkulAll as $mk): ?>
                                <option value="<?= $mk['id_matakuliah'] ?>"><?= esc($mk['kode_matakuliah'] . ' - ' . $mk['nama_matakuliah'] . ' (' . $mk['sks'] . ' SKS)') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100"><i class="fas fa-plus me-1"></i>Tambah ke KRS</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">KRS — <?= esc($mahasiswa['nama_lengkap']) ?> (<?= esc($mahasiswa['nim']) ?>)</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light"><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th><th width="70">Aksi</th></tr></thead>
                    <tbody>
                        <?php $totalSks = 0; foreach ($krsItems as $item): $totalSks += (int)$item['sks']; ?>
                            <tr>
                                <td><code><?= esc($item['kode_matakuliah']) ?></code></td>
                                <td><?= esc($item['nama_matakuliah']) ?></td>
                                <td><?= esc($item['sks']) ?></td>
                                <td><span class="badge bg-info"><?= esc($item['nilai'] ?? '-') ?></span></td>
                                <td><a href="<?= site_url('krs/delete/' . $item['id_krs']) ?>" onclick="return confirm('Hapus dari KRS?')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr><th colspan="2" class="text-end">Total SKS Diambil</th><th colspan="3"><?= $totalSks ?> SKS</th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
