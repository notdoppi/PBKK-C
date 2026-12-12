<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="alert alert-primary d-flex justify-content-between align-items-center">
    <div>
        <strong>Tahun Akademik Aktif:</strong>
        <?= $thnAktif ? esc($thnAktif['tahun_akademik'] . ' (' . $thnAktif['semester'] . ')') : 'Belum diatur' ?>
    </div>
    <a href="<?= site_url('tahun-akademik') ?>" class="btn btn-sm btn-primary">Kelola Tahun Akademik</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-primary border-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="small text-muted fw-bold">MAHASISWA</div><div class="h3 fw-bold mb-0"><?= $totalMahasiswa ?></div></div>
                <i class="fas fa-user-graduate fa-2x text-primary opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-success border-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="small text-muted fw-bold">DOSEN</div><div class="h3 fw-bold mb-0"><?= $totalDosen ?></div></div>
                <i class="fas fa-chalkboard-teacher fa-2x text-success opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-warning border-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="small text-muted fw-bold">MATA KULIAH</div><div class="h3 fw-bold mb-0"><?= $totalMatkul ?></div></div>
                <i class="fas fa-book fa-2x text-warning opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm border-start border-info border-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="small text-muted fw-bold">PRODI / JURUSAN</div><div class="h3 fw-bold mb-0"><?= $totalProdi ?> / <?= $totalJurusan ?></div></div>
                <i class="fas fa-sitemap fa-2x text-info opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users me-2"></i>Daftar Mahasiswa Terdaftar</span>
        <a href="<?= site_url('mahasiswa') ?>" class="btn btn-sm btn-outline-primary">Kelola Mahasiswa</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>NIM</th><th>Nama Lengkap</th><th>Program Studi</th><th>Jurusan</th><th>Aksi Cepat</th></tr>
            </thead>
            <tbody>
                <?php foreach ($mahasiswaList as $m): ?>
                    <tr>
                        <td><code><?= esc($m['nim']) ?></code></td>
                        <td class="fw-semibold"><?= esc($m['nama_lengkap']) ?></td>
                        <td><?= esc($m['nama_prodi']) ?></td>
                        <td class="small text-muted"><?= esc($m['nama_jurusan']) ?></td>
                        <td>
                            <a href="<?= site_url('krs?nim=' . $m['nim']) ?>" class="btn btn-xs btn-sm btn-outline-primary">KRS</a>
                            <a href="<?= site_url('khs?nim=' . $m['nim']) ?>" class="btn btn-xs btn-sm btn-outline-success">KHS</a>
                            <a href="<?= site_url('transkrip?nim=' . $m['nim']) ?>" class="btn btn-xs btn-sm btn-outline-info">Transkrip</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
