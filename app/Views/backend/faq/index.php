<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('actions') ?>
    <?php if (has_permission('faq.manage')): ?>
        <a href="<?= site_url('admin/faq/tambah') ?>" class="btn btn-primary">
            <i class="ki-duotone ki-plus fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>
            Tambah FAQ
        </a>
    <?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card card-flush">
    <div class="card-header border-0 pt-6 flex-wrap gap-3">
        <h2 class="card-title fw-bold">Daftar FAQ</h2>
        <form method="get" class="admin-filter-form">
            <input type="search" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm form-control-solid" placeholder="Cari FAQ...">
            <select name="status" class="form-select form-select-sm form-select-solid">
                <option value="">Semua status</option>
                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Menunggu</option>
                <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Terbit</option>
                <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draf</option>
            </select>
            <button class="btn btn-sm btn-primary" type="submit">Filter</button>
            <a href="<?= site_url('admin/faq') ?>" class="btn btn-sm btn-light">Reset</a>
        </form>
    </div>
    <div class="card-body pt-0">
        <?php if (has_permission('faq.manage')): ?>
            <?= view('backend/layouts/partials/selection_toolbar', ['action' => site_url('admin/faq/hapus-pilihan')]) ?>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-row-dashed gy-5 align-middle js-admin-datatable" <?= has_permission('faq.manage') ? 'data-selection-url="' . esc(site_url('admin/faq/hapus-pilihan'), 'attr') . '"' : '' ?>>
                <thead>
                    <tr class="fw-bold fs-8 text-uppercase text-gray-500">
                        <?php if (has_permission('faq.manage')): ?>
                            <th class="no-sort admin-select-column">
                                <label class="admin-select-all">
                                    <input type="checkbox" class="form-check-input" data-select-all aria-label="Pilih semua FAQ" <?= $faqs === [] ? 'disabled' : '' ?>>
                                    <span>Pilih</span>
                                </label>
                            </th>
                        <?php endif; ?>
                        <th>Pertanyaan dan Jawaban</th>
                        <th>Kategori</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th class="text-end no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($faqs as $faq): ?>
                        <tr>
                            <?php if (has_permission('faq.manage')): ?>
                                <td class="admin-select-column"><input type="checkbox" class="form-check-input" data-row-select value="<?= (int) $faq['id'] ?>" aria-label="Pilih FAQ"></td>
                            <?php endif; ?>
                            <td>
                                <div class="fw-bold text-gray-900"><?= esc($faq['question']) ?></div>
                                <div class="text-muted fs-7 text-truncate" style="max-width:560px"><?= $faq['answer'] !== '' ? esc($faq['answer']) : 'Menunggu jawaban admin.' ?></div>
                            </td>
                            <td><?= esc($faq['category']) ?></td>
                            <td><?= esc((string) $faq['sort_order']) ?></td>
                            <td>
                                <?php if ($faq['status'] === 'pending'): ?>
                                    <span class="badge badge-light-info">Menunggu</span>
                                <?php elseif ($faq['status'] === 'published'): ?>
                                    <span class="badge badge-light-success">Terbit</span>
                                <?php else: ?>
                                    <span class="badge badge-light-warning">Draf</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if (has_permission('faq.manage')): ?>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="<?= site_url('admin/faq/' . $faq['id'] . '/edit') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Edit" aria-label="Edit FAQ">
                                            <i class="ki-duotone ki-notepad-edit fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                        </a>
                                        <form method="post" action="<?= site_url('admin/faq/' . $faq['id'] . '/hapus') ?>" class="js-confirm-submit" data-confirm-title="Hapus FAQ?" data-confirm-text="FAQ akan dihapus." data-confirm-button="Ya, hapus">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-icon btn-light-danger" title="Hapus" aria-label="Hapus FAQ">
                                                <i class="ki-duotone ki-trash fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                            </button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($faqs === []): ?>
                        <tr><td colspan="<?= has_permission('faq.manage') ? '6' : '5' ?>" class="text-center text-muted py-10">Belum ada FAQ.</td></tr>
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
    const linkSelector = 'a[href*="/admin/faq/tambah"], a[href*="/admin/faq/"][href*="/edit"]';
    const formSelector = 'form[action*="/admin/faq/"][method="post"]';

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
