<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    #tabel-galeri .gallery-cover-wrap {
        display: block;
        flex: 0 0 50px;
        width: 50px;
        min-width: 50px;
        max-width: 50px;
        height: 50px;
        min-height: 50px;
        max-height: 50px;
        overflow: hidden;
    }

    #tabel-galeri .gallery-cover {
        display: block;
        width: 50px;
        min-width: 50px;
        max-width: 50px;
        height: 50px;
        min-height: 50px;
        max-height: 50px;
        object-fit: cover;
    }
</style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card card-flush">
    <div class="card-header border-0 pt-6">
        <h2 class="card-title fw-bold">Galeri Aktivitas HIMA SI</h2>
        <div class="card-toolbar">
            <a href="<?= site_url('admin/galeri/tambah') ?>" class="btn btn-primary">Tambah Galeri</a>
        </div>
    </div>
    <div class="card-body pt-0">
        <div class="table-responsive">
            <table id="tabel-galeri" class="table table-row-dashed align-middle gy-5 js-admin-datatable">
                <thead>
                    <tr class="fw-bold fs-7 text-uppercase text-gray-500">
                        <th>Galeri</th>
                        <th>Tanggal</th>
                        <th>Media</th>
                        <th>Status</th>
                        <th>Urutan</th>
                        <th class="text-end no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($galleries as $gallery): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if (! empty($gallery['cover_image'])): ?>
                                        <span class="symbol symbol-50px gallery-cover-wrap me-4 flex-shrink-0">
                                            <img src="<?= base_url($gallery['cover_image']) ?>" alt="" class="gallery-cover">
                                        </span>
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-bold text-gray-900"><?= esc($gallery['title']) ?></div>
                                        <?php if (! empty($gallery['description'])): ?>
                                            <div class="fs-7 text-muted"><?= esc(substr($gallery['description'], 0, 80)) ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td data-order="<?= ! empty($gallery['event_date']) ? esc($gallery['event_date'], 'attr') : '' ?>"><?= ! empty($gallery['event_date']) ? esc(date('d/m/Y', strtotime($gallery['event_date']))) : '-' ?></td>
                            <td><?= (int) $gallery['item_count'] ?> media</td>
                            <td>
                                <?php if ((int) $gallery['is_published'] === 1): ?>
                                    <span class="badge badge-light-success">Dipublikasikan</span>
                                <?php else: ?>
                                    <span class="badge badge-light-secondary">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td><?= (int) $gallery['sort_order'] ?></td>
                            <td class="text-end">
                                <form action="<?= site_url('admin/galeri/' . $gallery['id'] . '/publish') ?>" method="post" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-icon <?= (int) $gallery['is_published'] === 1 ? 'btn-light-warning' : 'btn-light-success' ?>" title="<?= (int) $gallery['is_published'] === 1 ? 'Sembunyikan' : 'Publikasikan' ?>" aria-label="<?= (int) $gallery['is_published'] === 1 ? 'Sembunyikan' : 'Publikasikan' ?> galeri <?= esc($gallery['title'], 'attr') ?>">
                                        <i class="ki-duotone <?= (int) $gallery['is_published'] === 1 ? 'ki-eye-slash' : 'ki-eye' ?> fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                    </button>
                                </form>
                                <a href="<?= site_url('admin/galeri/' . $gallery['id'] . '/edit') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Edit" aria-label="Edit galeri <?= esc($gallery['title'], 'attr') ?>">
                                    <i class="ki-duotone ki-notepad-edit fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                </a>
                                <form action="<?= site_url('admin/galeri/' . $gallery['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus galeri beserta seluruh media?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-icon btn-light-danger" title="Hapus" aria-label="Hapus galeri <?= esc($gallery['title'], 'attr') ?>">
                                        <i class="ki-duotone ki-trash fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
