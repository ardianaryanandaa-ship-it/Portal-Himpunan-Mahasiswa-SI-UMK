<?= $this->extend('backend/layouts/main') ?>

<?php $isEdit = $news !== null; ?>
<?php $action = $isEdit ? site_url('admin/berita/' . $news['id'] . '/edit') : site_url('admin/berita/tambah'); ?>

<?= $this->section('styles') ?>
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card card-flush news-form-card">
    <div class="card-body p-7 p-lg-10">
        <form method="post" action="<?= $action ?>" enctype="multipart/form-data" id="newsForm">
            <?= csrf_field() ?>
            <div class="row g-5">
                <div class="col-md-8">
                    <label class="form-label fw-semibold required" for="newsTitle">Judul Berita</label>
                    <div class="form-text mb-2">Gunakan judul yang ringkas, jelas, dan menggambarkan inti informasi.</div>
                    <input type="text" id="newsTitle" name="title" class="form-control form-control-solid mb-5" maxlength="200" required value="<?= esc(old('title', $news['title'] ?? '')) ?>">

                    <label class="form-label fw-semibold" for="newsExcerpt">Ringkasan Berita</label>
                    <div class="form-text mb-2">Ringkasan ditampilkan pada kartu berita dan menjadi pengantar sebelum isi lengkap.</div>
                    <textarea id="newsExcerpt" name="excerpt" class="form-control form-control-solid mb-5" rows="3" maxlength="1000" placeholder="Tuliskan inti berita dalam beberapa kalimat..."><?= esc(old('excerpt', $news['excerpt'] ?? '')) ?></textarea>

                    <label class="form-label fw-semibold required" for="editor">Isi Berita Lengkap</label>
                    <div class="form-text mb-3">Susun berita dengan pembuka, informasi utama, detail atau dampak kegiatan, lalu penutup. Gunakan heading dan daftar agar mudah dibaca.</div>
                    <div class="bg-white rounded border" style="min-height:360px" id="editor"><?= $news['content'] ?? '' ?></div>
                    <input type="hidden" name="content" id="contentInput" value="<?= esc(old('content', $news['content'] ?? '')) ?>">
                </div>
                <div class="col-md-4">
                    <div class="card bg-light border-0 mb-5">
                        <div class="card-body p-5">
                            <label class="form-label fw-semibold required">Status</label>
                            <select name="status" class="form-select form-select-solid mb-5">
                                <option value="draft" <?= old('status', $news['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draf</option>
                                <option value="published" <?= old('status', $news['status'] ?? '') === 'published' ? 'selected' : '' ?>>Terbit</option>
                            </select>

                            <label class="form-label fw-semibold">Thumbnail</label>
                            <input type="file" name="thumbnail" class="form-control form-control-solid" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">Gunakan gambar lanskap agar tampil optimal. Format JPG, PNG, atau WEBP, maksimal 2 MB.</div>
                            <?php if (! empty($news['thumbnail'])): ?>
                                <img src="<?= esc(base_url($news['thumbnail']), 'attr') ?>" alt="" class="w-100 rounded mt-3" style="height:130px;object-fit:cover">
                                <label class="form-check form-check-sm form-check-custom form-check-solid mt-3">
                                    <input class="form-check-input" type="checkbox" name="remove_thumbnail" value="1" <?= old('remove_thumbnail') === '1' ? 'checked' : '' ?>>
                                    <span class="form-check-label">Hapus thumbnail saat disimpan</span>
                                </label>
                            <?php endif; ?>

                            <label class="form-label fw-semibold mt-6" for="galleryImages">Foto Berita Lainnya</label>
                            <input type="file" id="galleryImages" name="gallery_images[]" class="form-control form-control-solid" accept="image/jpeg,image/png,image/webp" multiple>
                            <div class="form-text">Pilih beberapa foto sekaligus. Setiap foto maksimal 2 MB; foto akan tampil sebagai galeri yang bisa digeser.</div>
                            <?php if (! empty($galleryImages)): ?>
                                <div class="row g-2 mt-2">
                                    <?php foreach ($galleryImages as $galleryImage): ?>
                                        <div class="col-4">
                                            <img src="<?= esc(base_url($galleryImage['image']), 'attr') ?>" alt="Foto berita" class="w-100 rounded" style="height:72px;object-fit:cover">
                                            <label class="form-check form-check-sm form-check-custom form-check-solid mt-2">
                                                <input class="form-check-input" type="checkbox" name="remove_gallery_images[]" value="<?= (int) $galleryImage['id'] ?>" <?= in_array((string) $galleryImage['id'], (array) old('remove_gallery_images', []), true) ? 'checked' : '' ?>>
                                                <span class="form-check-label fs-8">Hapus</span>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="form-text">Centang foto yang ingin dihapus, lalu simpan perubahan.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="news-form-actions d-grid gap-2">
                        <button type="submit" form="newsForm" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' ?></button>
                        <a href="<?= site_url('admin/berita') ?>" class="btn btn-light">Batal</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script data-admin-modal-init>
function initializeNewsEditor() {
    const editorElement = document.getElementById('editor');
    const form = document.getElementById('newsForm');
    const hidden = document.getElementById('contentInput');
    if (!editorElement || !form || !hidden || editorElement.dataset.quillInitialized) return;
    editorElement.dataset.quillInitialized = 'true';

    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Tulis isi berita secara lengkap dan terstruktur...',
        modules: {
            toolbar: [
                [{ header: [2, 3, 4, false] }],
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['blockquote', 'link'],
                ['clean']
            ]
        }
    });

    quill.root.innerHTML = hidden.value || '';
    form.addEventListener('submit', function () {
        hidden.value = quill.root.innerHTML;
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeNewsEditor, { once: true });
} else {
    initializeNewsEditor();
}
</script>
<?= $this->endSection() ?>
