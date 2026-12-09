<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('content') ?>
<div class="card card-flush">
    <div class="card-header pt-6">
        <div class="card-title">
            <div>
                <h2 class="fw-bold mb-1">Slider Hero Beranda</h2>
                <p class="text-muted fs-7 fw-normal mb-0">Satu gambar digunakan bersama oleh teks-teks yang berganti pada hero beranda.</p>
            </div>
        </div>
    </div>
    <div class="card-body p-7 p-lg-10">
        <div class="row g-8">
            <div class="col-lg-4">
                <div class="border rounded p-5 h-100">
                    <h3 class="fs-4 fw-bold mb-4">Gambar Slider</h3>
                    <p class="text-muted mb-4">Gambar ini dipakai bersama seluruh teks slider.</p>
                    <?php if (! empty($imagePath)): ?>
                        <img src="<?= esc(base_url($imagePath), 'attr') ?>" alt="Gambar hero saat ini" class="rounded w-100 mb-4" style="max-height: 220px; object-fit: cover;">
                    <?php endif; ?>
                    <form method="post" action="<?= site_url('admin/slider/gambar') ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <label class="form-label fw-semibold" for="hero-image">Pilih gambar baru</label>
                        <input id="hero-image" type="file" name="image" class="form-control form-control-solid" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text mb-4">JPG, PNG, atau WEBP; maksimal 2 MB.</div>
                        <?php if (! empty($imagePath)): ?>
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove-image" <?= old('remove_image') === '1' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="remove-image">Gunakan gambar bawaan</label>
                            </div>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary w-100">Simpan Gambar</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="border rounded p-5">
                    <h3 class="fs-4 fw-bold mb-1">Teks yang Bergantian</h3>
                    <p class="text-muted mb-5">Tambahkan teks baru atau edit urutan dan teks yang sudah ada.</p>

                    <form method="post" action="<?= site_url('admin/slider/teks/tambah') ?>" class="d-flex flex-column flex-md-row gap-3 mb-6">
                        <?= csrf_field() ?>
                        <input type="text" name="slide_text" class="form-control form-control-solid" maxlength="150" required value="<?= esc(old('slide_text', '')) ?>" placeholder="Tulis teks slider baru">
                        <button type="submit" class="btn btn-primary text-nowrap">Tambah Teks</button>
                    </form>

                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed gy-4">
                            <thead>
                                <tr class="text-muted fw-bold fs-7 text-uppercase">
                                    <th>Urutan &amp; teks slider</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($slides as $slide): ?>
                                    <tr>
                                        <td>
                                            <form method="post" action="<?= site_url('admin/slider/teks/' . $slide['id'] . '/edit') ?>" class="d-flex gap-2">
                                                <?= csrf_field() ?>
                                                <input type="number" name="sort_order" class="form-control form-control-sm form-control-solid" min="0" required value="<?= (int) $slide['sort_order'] ?>" aria-label="Urutan teks" style="max-width: 82px;">
                                                <input type="text" name="slide_text" class="form-control form-control-sm form-control-solid" maxlength="150" required value="<?= esc($slide['slide_text']) ?>" aria-label="Teks slider">
                                                <button type="submit" class="btn btn-sm btn-light-primary">Simpan</button>
                                            </form>
                                        </td>
                                        <td>
                                            <?php if ((int) $slide['is_active'] === 1): ?>
                                                <span class="badge badge-light-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge badge-light-secondary">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-2">
                                                <form method="post" action="<?= site_url('admin/slider/teks/' . $slide['id'] . '/toggle') ?>">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-light-warning"><?= (int) $slide['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                                                </form>
                                                <form method="post" action="<?= site_url('admin/slider/teks/' . $slide['id'] . '/hapus') ?>" class="js-confirm-submit" data-confirm-title="Hapus teks slider?" data-confirm-text="Teks ini akan dihapus dari slider beranda." data-confirm-button="Ya, hapus">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-light-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if ($slides === []): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-8">Belum ada teks slider. Tambahkan teks di atas untuk memulai.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>