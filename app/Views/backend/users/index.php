<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('actions') ?>
    <a href="<?= site_url('admin/peran') ?>" class="btn btn-light-primary me-2">Atur Permission Role</a>
    <a href="<?= site_url('admin/pengguna/tambah') ?>" class="btn btn-primary">
        <i class="ki-duotone ki-plus fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>
        Tambah Pengguna
    </a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card card-flush">
    <div class="card-header border-0 pt-6 flex-wrap gap-3">
        <h2 class="card-title fw-bold">Daftar Pengguna</h2>
        <form method="get" action="<?= site_url('admin/pengguna') ?>" class="admin-filter-form">
            <input type="search" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm form-control-solid" placeholder="Cari nama, username, email...">
            <button class="btn btn-sm btn-light-primary" type="submit">Cari</button>
            <?php if ($keyword !== ''): ?>
                <a href="<?= site_url('admin/pengguna') ?>" class="btn btn-sm btn-light">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="card-body pt-0">
        <?= view('backend/layouts/partials/selection_toolbar', ['action' => site_url('admin/pengguna/hapus-pilihan')]) ?>
        <div class="table-responsive">
            <table class="table table-row-dashed gy-5 align-middle js-admin-datatable" data-selection-url="<?= esc(site_url('admin/pengguna/hapus-pilihan'), 'attr') ?>">
                <thead>
                    <tr class="fw-bold fs-8 text-uppercase text-gray-500">
                        <th class="no-sort admin-select-column">
                            <label class="admin-select-all">
                                <input type="checkbox" class="form-check-input" data-select-all aria-label="Pilih semua pengguna" <?= $users === [] ? 'disabled' : '' ?>>
                                <span>Pilih</span>
                            </label>
                        </th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Login Terakhir</th>
                        <th class="text-end no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="admin-select-column"><input type="checkbox" class="form-check-input" data-row-select value="<?= (int) $user['id'] ?>" <?= (int) $user['id'] === (int) session('user_id') ? 'disabled' : '' ?> aria-label="Pilih pengguna"></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if (! empty($user['avatar'])): ?>
                                        <img src="<?= esc(base_url($user['avatar']), 'attr') ?>" alt="" class="rounded-circle" style="width:40px;height:40px;object-fit:cover">
                                    <?php else: ?>
                                        <span class="symbol symbol-40px symbol-circle bg-light-primary">
                                            <span class="symbol-label text-primary fw-bold"><?= esc(mb_substr($user['full_name'], 0, 1)) ?></span>
                                        </span>
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-bold text-gray-900"><?= esc($user['full_name']) ?></div>
                                        <div class="text-muted fs-8">@<?= esc($user['username']) ?> &middot; <?= esc($user['email']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-light-primary"><?= esc($user['role_name'] ?: 'Tanpa Role') ?></span></td>
                            <td>
                                <?php if ((int) $user['is_active'] === 1): ?>
                                    <span class="badge badge-light-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-light-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted fs-8">
                                <?= ! empty($user['last_login_at']) ? esc(date('d/m/Y H:i', strtotime($user['last_login_at']))) : 'Belum pernah' ?>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="<?= site_url('admin/pengguna/' . $user['id'] . '/edit') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Edit" aria-label="Edit pengguna <?= esc($user['full_name'], 'attr') ?>">
                                        <i class="ki-duotone ki-notepad-edit fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                    </a>
                                    <?php if ((int) $user['id'] !== (int) session('user_id')): ?>
                                        <form method="post" action="<?= site_url('admin/pengguna/' . $user['id'] . '/toggle') ?>" class="js-confirm-submit" data-confirm-title="Ubah status pengguna?" data-confirm-text="Status aktif pengguna akan diubah.">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-icon btn-light-warning" title="<?= (int) $user['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>" aria-label="<?= (int) $user['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?> pengguna <?= esc($user['full_name'], 'attr') ?>">
                                                <i class="ki-duotone <?= (int) $user['is_active'] === 1 ? 'ki-toggle-on' : 'ki-toggle-off' ?> fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                            </button>
                                        </form>
                                        <form method="post" action="<?= site_url('admin/pengguna/' . $user['id'] . '/hapus') ?>" class="js-confirm-submit" data-confirm-title="Hapus pengguna?" data-confirm-text="Pengguna akan dihapus (soft delete)." data-confirm-button="Ya, hapus">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-icon btn-light-danger" title="Hapus" aria-label="Hapus pengguna <?= esc($user['full_name'], 'attr') ?>">
                                                <i class="ki-duotone ki-trash fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($users === []): ?>
                        <tr><td colspan="6" class="text-center text-muted py-10">Tidak ada pengguna ditemukan.</td></tr>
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
    const linkSelector = 'a[href*="/admin/pengguna/tambah"], a[href*="/admin/pengguna/"][href*="/edit"]';
    const formSelector = 'form[action*="/admin/pengguna/"][method="post"]';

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
