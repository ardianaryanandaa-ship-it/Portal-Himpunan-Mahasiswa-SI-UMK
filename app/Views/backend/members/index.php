<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('actions') ?>
    <?php if (has_permission('struktur.manage')): ?>
        <a href="<?= site_url('admin/divisi/anggota/tambah' . ($divisionId > 0 ? '?division_id=' . $divisionId : '')) ?>" class="btn btn-primary">Tambah Anggota</a>
    <?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card card-flush">
    <div class="card-header border-0 pt-6 flex-wrap gap-3">
        <h2 class="card-title fw-bold">Anggota Organisasi</h2>
        <form method="get" class="admin-filter-form">
            <input type="search" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm form-control-solid" placeholder="Cari nama/jabatan...">
            <select name="division_id" class="form-select form-select-sm form-select-solid">
                <option value="0">Semua divisi</option>
                <?php foreach ($divisions as $division): ?>
                    <option value="<?= (int) $division['id'] ?>" <?= $divisionId === (int) $division['id'] ? 'selected' : '' ?>><?= esc($division['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-primary" type="submit">Filter</button>
            <a href="<?= site_url('admin/divisi/anggota') ?>" class="btn btn-sm btn-light">Reset</a>
        </form>
    </div>
    <div class="card-body pt-0">
        <?php if (has_permission('struktur.manage')): ?>
            <?= view('backend/layouts/partials/selection_toolbar', ['action' => site_url('admin/divisi/anggota/hapus-pilihan')]) ?>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-row-dashed gy-5 align-middle js-admin-datatable" <?= has_permission('struktur.manage') ? 'data-selection-url="' . esc(site_url('admin/divisi/anggota/hapus-pilihan'), 'attr') . '"' : '' ?>>
                <thead>
                    <tr class="fw-bold fs-8 text-uppercase text-gray-500">
                        <?php if (has_permission('struktur.manage')): ?>
                            <th class="no-sort admin-select-column">
                                <label class="admin-select-all">
                                    <input type="checkbox" class="form-check-input" data-select-all aria-label="Pilih semua anggota" <?= $members === [] ? 'disabled' : '' ?>>
                                    <span>Pilih</span>
                                </label>
                            </th>
                        <?php endif; ?>
                        <th>Anggota</th>
                        <th>Divisi</th>
                        <th>Jabatan</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th class="text-end no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($members as $member): ?>
                        <tr>
                            <?php if (has_permission('struktur.manage')): ?>
                                <td class="admin-select-column"><input type="checkbox" class="form-check-input" data-row-select value="<?= (int) $member['id'] ?>" aria-label="Pilih anggota"></td>
                            <?php endif; ?>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if (! empty($member['photo'])): ?>
                                        <img src="<?= esc(base_url($member['photo']), 'attr') ?>" alt="" class="rounded-circle" style="width:42px;height:42px;object-fit:cover">
                                    <?php else: ?>
                                        <span class="symbol symbol-40px symbol-circle bg-light-primary"><span class="symbol-label text-primary fw-bold"><?= esc(mb_substr($member['name'], 0, 1)) ?></span></span>
                                    <?php endif; ?>
                                    <span class="fw-bold text-gray-900"><?= esc($member['name']) ?></span>
                                </div>
                            </td>
                            <td class="fs-7"><?= esc($member['division_name'] ?: '-') ?></td>
                            <td class="fs-7"><?= esc($member['position']) ?></td>
                            <td class="text-muted fs-8"><?= esc($member['period'] ?: '-') ?></td>
                            <td>
                                <?php if ((int) $member['is_active'] === 1): ?>
                                    <span class="badge badge-light-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-light-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <?php if (has_permission('struktur.manage')): ?>
                                        <a href="<?= site_url('admin/divisi/anggota/' . $member['id'] . '/edit') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Edit" aria-label="Edit anggota <?= esc($member['name'], 'attr') ?>">
                                            <i class="ki-duotone ki-notepad-edit fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                        </a>
                                        <form method="post" action="<?= site_url('admin/divisi/anggota/' . $member['id'] . '/toggle') ?>">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-icon btn-light-warning" title="<?= (int) $member['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>" aria-label="<?= (int) $member['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?> anggota <?= esc($member['name'], 'attr') ?>">
                                                <i class="ki-duotone <?= (int) $member['is_active'] === 1 ? 'ki-toggle-on' : 'ki-toggle-off' ?> fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                            </button>
                                        </form>
                                        <form method="post" action="<?= site_url('admin/divisi/anggota/' . $member['id'] . '/hapus') ?>" class="js-confirm-submit" data-confirm-title="Hapus anggota?" data-confirm-text="Data anggota akan dihapus." data-confirm-button="Ya, hapus">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-icon btn-light-danger" title="Hapus" aria-label="Hapus anggota <?= esc($member['name'], 'attr') ?>">
                                                <i class="ki-duotone ki-trash fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($members === []): ?>
                        <tr><td colspan="<?= has_permission('struktur.manage') ? '7' : '6' ?>" class="text-center text-muted py-10">Belum ada anggota.</td></tr>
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
    const linkSelector = 'a[href*="/admin/divisi/anggota/tambah"], a[href*="/admin/divisi/anggota/"][href*="/edit"]';
    const formSelector = 'form[action*="/admin/divisi/anggota/"][method="post"]';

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
