<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('actions') ?>
    <?php $exportQuery = http_build_query(array_filter(['q' => $keyword, 'status' => $filterStatus, 'category' => $filterCategory])); ?>
    <?php if (has_permission('aspirasi.view')): ?>
        <a href="<?= site_url('admin/aspirasi/ekspor') . ($exportQuery ? '?' . $exportQuery : '') ?>" class="btn btn-light-success">
            <i class="ki-duotone ki-file-down fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>
            Ekspor CSV
        </a>
    <?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row g-4 mb-6">
    <?php
    $cards = [
        'all'         => ['Semua', 'primary'],
        'pending'     => ['Menunggu', 'warning'],
        'read'        => ['Dibaca', 'info'],
        'followed_up' => ['Ditindaklanjuti', 'success'],
        'published'   => ['Ditampilkan', 'dark'],
    ];
    ?>
    <?php foreach ($cards as $key => [$label, $color]): ?>
        <div class="col-6 col-md">
            <div class="card card-flush h-100">
                <div class="card-body py-5">
                    <div class="text-<?= esc($color) ?> fs-2 fw-bold"><?= (int) $counts[$key] ?></div>
                    <div class="text-gray-700 fw-semibold fs-7"><?= esc($label) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card card-flush">
    <div class="card-header border-0 pt-6">
        <h2 class="card-title fw-bold">Daftar Aspirasi</h2>
    </div>
    <div class="card-body pt-2">
        <form method="get" action="<?= site_url('admin/aspirasi') ?>" class="admin-filter-form">
            <input type="search" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm form-control-solid" placeholder="Cari subjek, pesan, nama, NIM...">
            <select name="status" class="form-select form-select-sm form-select-solid">
                <option value="">Semua status</option>
                <?php foreach ($statuses as $value => $label): ?>
                    <option value="<?= esc($value, 'attr') ?>" <?= $filterStatus === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="category" class="form-select form-select-sm form-select-solid">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $value => $label): ?>
                    <option value="<?= esc($value, 'attr') ?>" <?= $filterCategory === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="<?= site_url('admin/aspirasi') ?>" class="btn btn-sm btn-light">Reset</a>
        </form>

        <?php if (has_permission('aspirasi.manage')): ?>
            <?= view('backend/layouts/partials/selection_toolbar', ['action' => site_url('admin/aspirasi/hapus-pilihan')]) ?>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-row-dashed align-middle gy-5 js-admin-datatable" <?= has_permission('aspirasi.manage') ? 'data-selection-url="' . esc(site_url('admin/aspirasi/hapus-pilihan'), 'attr') . '"' : '' ?>>
                <thead>
                    <tr class="fw-bold fs-8 text-uppercase text-gray-500">
                        <?php if (has_permission('aspirasi.manage')): ?>
                            <th class="no-sort admin-select-column">
                                <label class="admin-select-all">
                                    <input type="checkbox" class="form-check-input" data-select-all aria-label="Pilih semua aspirasi" <?= $aspirations === [] ? 'disabled' : '' ?>>
                                    <span>Pilih</span>
                                </label>
                            </th>
                        <?php endif; ?>
                        <th>Tanggal</th>
                        <th>Pengirim</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tampilan</th>
                        <th class="text-end no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($aspirations as $aspiration): ?>
                        <?php
                        $statusColors = ['pending' => 'warning', 'read' => 'info', 'followed_up' => 'success'];
                        $sender = (int) $aspiration['is_anonymous'] === 1 ? 'Anonim' : ($aspiration['name'] ?: 'Tanpa Nama');
                        ?>
                        <tr>
                            <?php if (has_permission('aspirasi.manage')): ?>
                                <td class="admin-select-column"><input type="checkbox" class="form-check-input" data-row-select value="<?= (int) $aspiration['id'] ?>" aria-label="Pilih aspirasi"></td>
                            <?php endif; ?>
                            <td class="text-gray-700 fs-7"><?= esc(date('d/m/Y H:i', strtotime($aspiration['created_at']))) ?></td>
                            <td>
                                <div class="fw-bold text-gray-900"><?= esc($sender) ?></div>
                                <?php if ((int) $aspiration['is_anonymous'] !== 1 && $aspiration['nim']): ?>
                                    <div class="fs-8 text-muted">NIM <?= esc($aspiration['nim']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold text-gray-800"><?= esc($aspiration['subject']) ?></td>
                            <td class="fs-7"><?= esc($categories[$aspiration['category']] ?? ucfirst($aspiration['category'])) ?></td>
                            <td><span class="badge badge-light-<?= esc($statusColors[$aspiration['status']] ?? 'secondary') ?>"><?= esc($statuses[$aspiration['status']] ?? ucfirst($aspiration['status'])) ?></span></td>
                            <td>
                                <?php if ((int) $aspiration['is_published'] === 1): ?>
                                    <span class="badge badge-light-primary">Ditampilkan</span>
                                <?php else: ?>
                                    <span class="badge badge-light-secondary">Tidak</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= site_url('admin/aspirasi/' . $aspiration['id']) ?>" class="btn btn-sm btn-icon btn-light-primary" title="Lihat detail" aria-label="Lihat detail aspirasi <?= esc($aspiration['subject'], 'attr') ?>">
                                    <i class="ki-duotone ki-eye fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($aspirations === []): ?>
                        <tr><td colspan="<?= has_permission('aspirasi.manage') ? '8' : '7' ?>" class="text-center text-muted py-10">Tidak ada aspirasi sesuai filter.</td></tr>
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
    const aspirationPath = new URL(<?= json_encode(site_url('admin/aspirasi')) ?>, window.location.href).pathname.replace(/\/$/, '');
    const formSelector = 'form[action*="/admin/aspirasi/"][method="post"]';

    function isAspirationsDetailLink(link) {
        const path = new URL(link.href, window.location.href).pathname;
        return path.startsWith(aspirationPath + '/') && /^\d+\/?$/.test(path.slice(aspirationPath.length + 1));
    }

    document.addEventListener('click', function (event) {
        const target = event.target instanceof Element ? event.target : event.target.parentElement;
        const link = target && target.closest('a[href]');
        if (!link || !isAspirationsDetailLink(link) || event.defaultPrevented || link.target) return;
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
