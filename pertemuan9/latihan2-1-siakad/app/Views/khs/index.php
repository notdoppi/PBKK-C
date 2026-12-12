<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="get" action="<?= site_url('khs') ?>" class="row g-3 align-items-end">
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
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Lihat KHS</button></div>
        </form>
    </div>
</div>

<?php if ($mahasiswa): ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <strong>KARTU HASIL STUDI (KHS)</strong><br>
            <small class="text-muted"><?= esc($mahasiswa['nim']) ?> — <?= esc($mahasiswa['nama_lengkap']) ?> (<?= esc($mahasiswa['nama_prodi']) ?>)</small>
        </div>
        <span class="badge bg-success fs-6">IPS: <?= number_format($ips, 2) ?></span>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light"><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th><th>Bobot</th><th>Mutu (SKS×Bobot)</th></tr></thead>
            <tbody>
                <?php foreach ($krsItems as $item): ?>
                    <tr>
                        <td><code><?= esc($item['kode_matakuliah']) ?></code></td>
                        <td><?= esc($item['nama_matakuliah']) ?></td>
                        <td><?= esc($item['sks']) ?></td>
                        <td class="fw-bold"><?= esc($item['nilai'] ?? '-') ?></td>
                        <td><?= number_format($item['bobot'], 1) ?></td>
                        <td><?= number_format($item['mutu'], 1) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="2" class="text-end">Total</td>
                    <td><?= $totalSks ?> SKS</td>
                    <td colspan="2" class="text-end">Total Mutu</td>
                    <td><?= number_format($totalBobot, 1) ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
