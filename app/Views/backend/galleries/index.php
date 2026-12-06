<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('actions') ?>
    <?php if (has_permission('galeri.manage')): ?>
        <a href="<?= site_url('admin/galeri/tambah') ?>" class="btn btn-primary">
            <i class="ki-duotone ki-plus fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>
            Tambah Galeri
        </a>
    <?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row g-5">
    <?php foreach ($galleries as $gallery): ?>
        <div class="col-sm-6 col-xl-4">
            <div class="card card-flush h-100">
                <img src="<?= esc(base_url($gallery['image']), 'attr') ?>" alt="<?= esc($gallery['title'], 'attr') ?>" style="height:190px;object-fit:cover" class="card-img-top">
                <div class="card-body p-5">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <h3 class="fs-6 fw-bold text-gray-900 mb-0"><?= esc($gallery['title']) ?></h3>
                        <?php if ((int) $gallery['is_active'] === 1): ?>
                            <span class="badge badge-light-success fs-9">Aktif</span>
                        <?php else: ?>
                            <span class="badge badge-light-danger fs-9">Nonaktif</span>
                        <?php endif; ?>
                    </div>
                    <div class="text-muted fs-8 mb-2">
                        <?= ! empty($gallery['event_date']) ? esc(date('d M Y', strtotime($gallery['event_date']))) : 'Tanpa tanggal' ?>
                        &middot; Urutan <?= (int) $gallery['sort_order'] ?>
                    </div>
                    <?php if (! empty($gallery['description'])): ?>
                        <p class="text-muted fs-8 mb-4"><?= esc(mb_strimwidth($gallery['description'], 0, 110, '...')) ?></p>
                    <?php endif; ?>
                    <div class="d-flex flex-wrap gap-2">
                        <?php if (has_permission('galeri.manage')): ?>
                            <a href="<?= site_url('admin/galeri/' . $gallery['id'] . '/edit') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Edit" aria-label="Edit galeri <?= esc($gallery['title'], 'attr') ?>">
                                <i class="ki-duotone ki-notepad-edit fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                            </a>
                            <form method="post" action="<?= site_url('admin/galeri/' . $gallery['id'] . '/toggle') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-icon btn-light-warning" title="<?= (int) $gallery['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>" aria-label="<?= (int) $gallery['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?> galeri <?= esc($gallery['title'], 'attr') ?>">
                                    <i class="ki-duotone <?= (int) $gallery['is_active'] === 1 ? 'ki-toggle-on' : 'ki-toggle-off' ?> fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                </button>
                            </form>
                            <form method="post" action="<?= site_url('admin/galeri/' . $gallery['id'] . '/hapus') ?>" class="js-confirm-submit" data-confirm-title="Hapus galeri?" data-confirm-text="Foto akan dihapus dari galeri." data-confirm-button="Ya, hapus">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-icon btn-light-danger" title="Hapus" aria-label="Hapus galeri <?= esc($gallery['title'], 'attr') ?>">
                                    <i class="ki-duotone ki-trash fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if ($galleries === []): ?>
        <div class="col-12"><div class="alert alert-light text-center text-muted">Belum ada foto galeri.</div></div>
    <?php endif; ?>
</div>
<div class="mt-5"><?= $pager->links() ?></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const linkSelector = 'a[href*="/admin/galeri/tambah"], a[href*="/admin/galeri/"][href*="/edit"]';
    const formSelector = 'form[action*="/admin/galeri/"][method="post"]';

    document.addEventListener('click', function (event) {
        const target = event.target instanceof Element ? event.target : event.target.parentElement;
        const link = target && target.closest(linkSelector);
        if (!link || event.defaultPrevented || link.target || link.hasAttribute('download')) return;
        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        event.preventDefault();
        window.BackendAjax.openModal(link.href);
    });

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (event.defaultPrevented || !(form instanceof HTMLFormElement) || !form.matches(formSelector)) return;

        event.preventDefault();
        window.BackendAjax.submitForm(form);
    });
})();
</script>
<?= $this->endSection() ?>
