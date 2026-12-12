<?= $this->extend('public/_layout') ?>
<?= $this->section('content') ?>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 p-4">
                <h1 class="fw-bold text-success mb-3"><i class="fas fa-envelope me-2"></i>Hubungi Kami</h1>
                <p class="text-muted">Halaman <strong>Contact</strong> ini memanggil method <code>Home::contact()</code> dan <code>Home::sendContact()</code> melalui router CodeIgniter 4.</p>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                                <li><?= esc($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('contact') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pesan</label>
                        <textarea name="message" rows="4" class="form-control" required><?= old('message') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane me-1"></i>Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
