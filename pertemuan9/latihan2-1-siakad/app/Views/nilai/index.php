<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="get" action="<?= site_url('nilai') ?>" class="row g-3 align-items-end">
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

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Form Input Nilai Mahasiswa</div>
    <div class="card-body">
        <form action="<?= site_url('nilai/update') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="nim" value="<?= esc($selectedNim) ?>">
            <input type="hidden" name="id_thn_akad" value="<?= esc($selectedThn) ?>">
            <table class="table table-bordered align-middle">
                <thead class="table-light"><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th width="160">Nilai Huruf</th></tr></thead>
                <tbody>
                    <?php foreach ($krsItems as $item): ?>
                        <tr>
                            <td><code><?= esc($item['kode_matakuliah']) ?></code></td>
                            <td><?= esc($item['nama_matakuliah']) ?></td>
                            <td><?= esc($item['sks']) ?></td>
                            <td>
                                <select name="nilai[<?= $item['id_krs'] ?>]" class="form-select form-select-sm">
                                    <option value="">-- Belum Ada --</option>
                                    <?php foreach ($grades as $g): ?>
                                        <option value="<?= $g ?>" <?= $item['nilai'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i>Simpan Semua Nilai</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
