<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('actions') ?>
    <?php if (has_permission('rekrutmen.manage')): ?>
        <a href="<?= site_url('admin/rekrutmen/tambah') ?>" class="btn btn-primary">Tambah Periode</a>
    <?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card card-flush">
    <div class="card-header border-0 pt-6">
        <h2 class="card-title fw-bold">Periode Rekrutmen</h2>
    </div>
    <div class="card-body pt-0">
        <?php if (has_permission('rekrutmen.manage')): ?>
            <?= view('backend/layouts/partials/selection_toolbar', ['action' => site_url('admin/rekrutmen/hapus-pilihan')]) ?>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-row-dashed gy-5 align-middle js-admin-datatable" <?= has_permission('rekrutmen.manage') ? 'data-selection-url="' . esc(site_url('admin/rekrutmen/hapus-pilihan'), 'attr') . '"' : '' ?>>
                <thead>
                    <tr class="fw-bold fs-8 text-uppercase text-gray-500">
                        <?php if (has_permission('rekrutmen.manage')): ?>
                            <th class="no-sort admin-select-column">
                                <label class="admin-select-all">
                                    <input type="checkbox" class="form-check-input" data-select-all aria-label="Pilih semua periode rekrutmen" <?= $periods === [] ? 'disabled' : '' ?>>
                                    <span>Pilih</span>
                                </label>
                            </th>
                        <?php endif; ?>
                        <th>Periode</th>
                        <th>Rentang Pendaftaran</th>
                        <th>Status</th>
                        <th class="text-end no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($periods as $period): ?>
                        <tr>
                            <?php if (has_permission('rekrutmen.manage')): ?>
                                <td class="admin-select-column"><input type="checkbox" class="form-check-input" data-row-select value="<?= (int) $period['id'] ?>" aria-label="Pilih periode rekrutmen"></td>
                            <?php endif; ?>
                            <td>
                                <div class="fw-bold text-gray-900"><?= esc($period['title']) ?></div>
                            </td>
                            <td class="fs-8 text-muted">
                                <?= esc(date('d/m/Y', strtotime($period['start_date']))) ?> &ndash; <?= esc(date('d/m/Y', strtotime($period['end_date']))) ?>
                            </td>
                            <td>
                                <?php if ($period['status'] === 'published'): ?>
                                    <span class="badge badge-light-success">Terbit</span>
                                <?php elseif ($period['status'] === 'closed'): ?>
                                    <span class="badge badge-light-dark">Ditutup</span>
                                <?php else: ?>
                                    <span class="badge badge-light-warning">Draf</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end flex-wrap gap-2">
                                    <?php if (has_permission('rekrutmen.manage')): ?>
                                        <a href="<?= site_url('admin/rekrutmen/' . $period['id'] . '/edit') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Edit" aria-label="Edit periode rekrutmen <?= esc($period['title'], 'attr') ?>">
                                            <i class="ki-duotone ki-notepad-edit fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                        </a>
                                        <form method="post" action="<?= site_url('admin/rekrutmen/' . $period['id'] . '/hapus') ?>" class="js-confirm-submit" data-confirm-title="Hapus periode?" data-confirm-text="Periode rekrutmen akan dihapus (soft delete)." data-confirm-button="Ya, hapus">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-icon btn-light-danger" title="Hapus" aria-label="Hapus periode rekrutmen <?= esc($period['title'], 'attr') ?>">
                                                <i class="ki-duotone ki-trash fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($periods === []): ?>
                        <tr><td colspan="<?= has_permission('rekrutmen.manage') ? '5' : '4' ?>" class="text-center text-muted py-10">Belum ada periode rekrutmen.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const linkSelector = 'a[href*="/admin/rekrutmen/tambah"], a[href*="/admin/rekrutmen/"][href*="/edit"]';
    const formSelector = 'form[action*="/admin/rekrutmen/"][method="post"]';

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
