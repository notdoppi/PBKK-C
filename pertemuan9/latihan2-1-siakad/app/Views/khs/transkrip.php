<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="get" action="<?= site_url('transkrip') ?>" class="row g-3 align-items-end">
            <div class="col-md-10">
                <label class="form-label fw-semibold">Pilih Mahasiswa</label>
                <select name="nim" class="form-select">
                    <?php foreach ($mhsList as $m): ?>
                        <option value="<?= esc($m['nim']) ?>" <?= $m['nim'] === $selectedNim ? 'selected' : '' ?>><?= esc($m['nim'] . ' — ' . $m['nama_lengkap']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2"><button type="submit" class="btn btn-primary w-100">Tampilkan</button></div>
        </form>
    </div>
</div>

<?php if ($mahasiswa): ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div>
            <strong>TRANSKRIP NILAI AKADEMIK</strong><br>
            <small class="text-muted"><?= esc($mahasiswa['nim']) ?> — <?= esc($mahasiswa['nama_lengkap']) ?> | <?= esc($mahasiswa['nama_prodi']) ?></small>
        </div>
        <span class="badge bg-primary fs-6">IPK: <?= number_format($ipk, 2) ?></span>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-light"><tr><th>Tahun / Sem</th><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th><th>Mutu</th></tr></thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td class="small"><?= esc($item['tahun_akademik'] . ' ' . $item['semester']) ?></td>
                        <td><code><?= esc($item['kode_matakuliah']) ?></code></td>
                        <td><?= esc($item['nama_matakuliah']) ?></td>
                        <td><?= esc($item['sks']) ?></td>
                        <td class="fw-bold"><?= esc($item['nilai'] ?? '-') ?></td>
                        <td><?= number_format($item['mutu'], 1) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="3" class="text-end">Total SKS Kumulatif</td>
                    <td><?= $totalSks ?> SKS</td>
                    <td class="text-end">Total Mutu</td>
                    <td><?= number_format($totalBobot, 1) ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
