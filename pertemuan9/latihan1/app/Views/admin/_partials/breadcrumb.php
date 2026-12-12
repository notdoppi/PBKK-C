<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-white px-3 py-2 rounded shadow-sm mb-0">
        <li class="breadcrumb-item"><a href="<?= site_url('admin') ?>">Admin</a></li>
        <?php if (! empty($breadcrumb)): ?>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($breadcrumb) ?></li>
        <?php endif; ?>
    </ol>
</nav>
