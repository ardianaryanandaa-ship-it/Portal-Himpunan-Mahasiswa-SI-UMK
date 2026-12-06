<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('actions') ?>
    <?php if (has_permission('berita.manage')): ?>
        <a href="<?= site_url('admin/berita/tambah') ?>" class="btn btn-primary">
            <i class="ki-duotone ki-plus fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>
            Tambah Berita
        </a>
    <?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card card-flush">
    <div class="card-header border-0 pt-6 flex-wrap gap-3">
        <h2 class="card-title fw-bold">Daftar Berita</h2>
        <form method="get" class="admin-filter-form">
            <input type="search" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm form-control-solid" placeholder="Cari judul...">
            <select name="status" class="form-select form-select-sm form-select-solid">
                <option value="">Semua status</option>
                <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Terbit</option>
                <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draf</option>
            </select>
            <button class="btn btn-sm btn-primary" type="submit">Filter</button>
            <a href="<?= site_url('admin/berita') ?>" class="btn btn-sm btn-light">Reset</a>
        </form>
    </div>
    <div class="card-body pt-0">
        <?php if (has_permission('berita.manage')): ?>
            <?= view('backend/layouts/partials/selection_toolbar', ['action' => site_url('admin/berita/hapus-pilihan')]) ?>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-row-dashed gy-5 align-middle js-admin-datatable" <?= has_permission('berita.manage') ? 'data-selection-url="' . esc(site_url('admin/berita/hapus-pilihan'), 'attr') . '"' : '' ?>>
                <thead>
                    <tr class="fw-bold fs-8 text-uppercase text-gray-500">
                        <?php if (has_permission('berita.manage')): ?>
                            <th class="no-sort admin-select-column">
                                <label class="admin-select-all">
                                    <input type="checkbox" class="form-check-input" data-select-all aria-label="Pilih semua berita" <?= $news === [] ? 'disabled' : '' ?>>
                                    <span>Pilih</span>
                                </label>
                            </th>
                        <?php endif; ?>
                        <th>Berita</th>
                        <th>Status</th>
                        <th>Tanggal Terbit</th>
                        <th class="text-end no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($news as $item): ?>
                        <tr>
                            <?php if (has_permission('berita.manage')): ?>
                                <td class="admin-select-column"><input type="checkbox" class="form-check-input" data-row-select value="<?= (int) $item['id'] ?>" aria-label="Pilih berita"></td>
                            <?php endif; ?>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if (! empty($item['thumbnail'])): ?>
                                        <img src="<?= esc(base_url($item['thumbnail']), 'attr') ?>" alt="" style="width:72px;height:50px;object-fit:cover" class="rounded">
                                    <?php else: ?>
                                        <span class="bg-light rounded d-flex align-items-center justify-content-center" style="width:72px;height:50px">
                                            <i class="ki-duotone ki-picture fs-2 text-muted"><span class="path1"></span><span class="path2"></span></i>
                                        </span>
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-bold text-gray-900"><?= esc($item['title']) ?></div>
                                        <div class="text-muted fs-8">/berita/<?= esc($item['slug']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if ($item['status'] === 'published'): ?>
                                    <span class="badge badge-light-success">Terbit</span>
                                <?php else: ?>
                                    <span class="badge badge-light-warning">Draf</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted fs-8"><?= ! empty($item['published_at']) ? esc(date('d/m/Y H:i', strtotime($item['published_at']))) : '-' ?></td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <?php if (has_permission('berita.manage')): ?>
                                        <a href="<?= site_url('admin/berita/' . $item['id'] . '/edit') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Edit" aria-label="Edit berita <?= esc($item['title'], 'attr') ?>">
                                            <i class="ki-duotone ki-notepad-edit fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                        </a>
                                        <form method="post" action="<?= site_url('admin/berita/' . $item['id'] . '/hapus') ?>" class="js-confirm-submit" data-confirm-title="Hapus berita?" data-confirm-text="Berita akan dihapus (soft delete)." data-confirm-button="Ya, hapus">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-icon btn-light-danger" title="Hapus" aria-label="Hapus berita <?= esc($item['title'], 'attr') ?>">
                                                <i class="ki-duotone ki-trash fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($news === []): ?>
                        <tr><td colspan="<?= has_permission('berita.manage') ? '5' : '4' ?>" class="text-center text-muted py-10">Belum ada berita.</td></tr>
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
    const linkSelector = 'a[href*="/admin/berita/tambah"], a[href*="/admin/berita/"][href*="/edit"]';
    const formSelector = 'form[action*="/admin/berita/"][method="post"]';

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
