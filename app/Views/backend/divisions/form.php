<?= $this->extend('backend/layouts/main') ?>

<?php $isEdit = $division !== null; ?>
<?php $action = $isEdit ? site_url('admin/divisi/' . $division['id'] . '/edit') : site_url('admin/divisi/tambah'); ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card card-flush">
            <div class="card-body p-7 p-lg-10">
                <form method="post" action="<?= $action ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-5">
                        <label class="form-label fw-semibold required">Nama Divisi</label>
                        <input type="text" name="name" class="form-control form-control-solid" maxlength="150" required value="<?= esc(old('name', $division['name'] ?? '')) ?>">
                    </div>
                    <div class="mb-5">
                        <label class="form-label fw-semibold required" for="division-type">Jenis Divisi</label>
                        <select id="division-type" name="division_type" class="form-select form-select-solid" required>
                            <?php $selectedType = old('division_type', $division['division_type'] ?? 'department'); ?>
                            <option value="department" <?= $selectedType === 'department' ? 'selected' : '' ?>>Departemen</option>
                            <option value="bph" <?= $selectedType === 'bph' ? 'selected' : '' ?>>BPH</option>
                        </select>
                    </div>
                    <div class="mb-5">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" class="form-control form-control-solid" rows="4"><?= esc(old('description', $division['description'] ?? '')) ?></textarea>
                    </div>
                    <div class="mb-5">
                        <label class="form-label fw-semibold">Pratinjau Kartu Departemen</label>
                        <div class="organization-poster-admin-preview" data-organization-poster-preview>
                            <?php if (! empty($division['poster_image'])): ?>
                                <img
                                    src="<?= esc(base_url($division['poster_image']), 'attr') ?>"
                                    data-initial-src="<?= esc(base_url($division['poster_image']), 'attr') ?>"
                                    data-organization-poster-image
                                    alt=""
                                >
                            <?php else: ?>
                                <img data-initial-src="" data-organization-poster-image alt="" hidden>
                            <?php endif; ?>
                            <span
                                class="organization-poster-admin-preview-placeholder"
                                data-organization-poster-placeholder
                                <?= ! empty($division['poster_image']) ? 'hidden' : '' ?>
                            >
                                <?= ! empty($division['poster_image']) ? 'Poster ini akan dihapus saat disimpan.' : 'Belum ada poster dipilih.' ?>
                            </span>
                            <div class="organization-poster-admin-preview-copy">
                                <span data-organization-poster-category><?= $selectedType === 'bph' ? 'BPH HIMA SI UMK' : 'DEPARTEMEN HIMA SI' ?></span>
                                <strong data-organization-poster-title><?= esc(old('name', $division['name'] ?? 'Nama Departemen') ?: 'Nama Departemen') ?></strong>
                                <p data-organization-poster-description><?= esc(old('description', $division['description'] ?? '') ?: 'Deskripsi departemen akan tampil di landing.') ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="mb-5">
                        <label class="form-label fw-semibold" for="division-poster">Gambar Poster</label>
                        <input id="division-poster" type="file" name="poster_image" class="form-control form-control-solid" accept="image/jpeg,image/png,image/webp" data-organization-poster-input>
                        <div class="form-text mb-3">Gambar akan memenuhi seluruh kartu di landing. Gunakan JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.</div>
                        <div class="form-text text-danger" data-organization-poster-error hidden>Gambar ini tidak dapat ditampilkan sebagai pratinjau.</div>
                        <?php if (! empty($division['poster_image'])): ?>
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="remove_poster" value="1" id="remove-division-poster" data-organization-poster-remove>
                                <label class="form-check-label fw-semibold" for="remove-division-poster">Hapus poster saat ini</label>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-6">
                        <label class="form-label fw-semibold">Urutan Tampil</label>
                        <input type="number" name="sort_order" class="form-control form-control-solid" min="0" value="<?= esc(old('sort_order', $division['sort_order'] ?? 0)) ?>">
                    </div>
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Divisi' ?></button>
                        <a href="<?= site_url('admin/divisi') ?>" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
