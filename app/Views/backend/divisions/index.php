<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('actions') ?>
    <div class="d-flex gap-2">
        <?php if (has_permission('struktur.manage')): ?>
            <a href="<?= site_url('admin/divisi/anggota') ?>" class="btn btn-light-primary">Kelola Anggota</a>
            <a href="<?= site_url('admin/divisi/tambah') ?>" class="btn btn-primary">Tambah Divisi</a>
        <?php endif; ?>
    </div>
<?= $this->endSection() ?>

    <?= $this->section('scripts') ?>
    <script>
    (function () {
        const linkSelector = 'a[href*="/admin/divisi/tambah"], a[href*="/admin/divisi/"][href*="/edit"]';
        const formSelector = 'form[action*="/admin/divisi/"][method="post"]';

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

<?= $this->section('content') ?>
<div class="card card-flush">
    <div class="card-header border-0 pt-6">
        <h2 class="card-title fw-bold">Daftar Divisi</h2>
    </div>
    <div class="card-body pt-0">
        <?php if (has_permission('struktur.manage')): ?>
            <?= view('backend/layouts/partials/selection_toolbar', ['action' => site_url('admin/divisi/hapus-pilihan')]) ?>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-row-dashed gy-5 align-middle js-admin-datatable" <?= has_permission('struktur.manage') ? 'data-selection-url="' . esc(site_url('admin/divisi/hapus-pilihan'), 'attr') . '"' : '' ?>>
                <thead>
                    <tr class="fw-bold fs-8 text-uppercase text-gray-500">
                        <?php if (has_permission('struktur.manage')): ?>
                            <th class="no-sort admin-select-column">
                                <label class="admin-select-all">
                                    <input type="checkbox" class="form-check-input" data-select-all aria-label="Pilih semua divisi" <?= $divisions === [] ? 'disabled' : '' ?>>
                                    <span>Pilih</span>
                                </label>
                            </th>
                        <?php endif; ?>
                        <th>Urutan</th>
                        <th>Divisi</th>
                        <th>Deskripsi</th>
                        <th>Anggota</th>
                        <th class="text-end no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($divisions as $division): ?>
                        <tr>
                            <?php if (has_permission('struktur.manage')): ?>
                                <td class="admin-select-column">
                                    <input type="checkbox" class="form-check-input" data-row-select value="<?= (int) $division['id'] ?>" <?= (int) ($memberCounts[(int) $division['id']] ?? 0) > 0 ? 'disabled title="Pindahkan atau hapus anggota divisi terlebih dahulu."' : '' ?> aria-label="Pilih divisi">
                                </td>
                            <?php endif; ?>
                            <td class="text-muted"><?= (int) $division['sort_order'] ?></td>
                            <td class="fw-bold text-gray-900"><?= esc($division['name']) ?></td>
                            <td class="text-muted fs-7"><?= esc(mb_strimwidth((string) $division['description'], 0, 120, '...')) ?></td>
                            <td><span class="badge badge-light-primary"><?= (int) ($memberCounts[(int) $division['id']] ?? 0) ?> orang</span></td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <?php if (has_permission('struktur.manage')): ?>
                                        <a href="<?= site_url('admin/divisi/anggota?division_id=' . $division['id']) ?>" class="btn btn-sm btn-icon btn-light" title="Lihat anggota" aria-label="Lihat anggota divisi <?= esc($division['name'], 'attr') ?>">
                                            <i class="ki-duotone ki-people fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                        </a>
                                        <a href="<?= site_url('admin/divisi/' . $division['id'] . '/edit') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Edit" aria-label="Edit divisi <?= esc($division['name'], 'attr') ?>">
                                            <i class="ki-duotone ki-notepad-edit fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                        </a>
                                        <form method="post" action="<?= site_url('admin/divisi/' . $division['id'] . '/hapus') ?>" class="js-confirm-submit" data-confirm-title="Hapus divisi?" data-confirm-text="Divisi hanya bisa dihapus jika tidak memiliki anggota." data-confirm-button="Ya, hapus">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-icon btn-light-danger" title="Hapus" aria-label="Hapus divisi <?= esc($division['name'], 'attr') ?>">
                                                <i class="ki-duotone ki-trash fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($divisions === []): ?>
                        <tr><td colspan="<?= has_permission('struktur.manage') ? '6' : '5' ?>" class="text-center text-muted py-10">Belum ada divisi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
