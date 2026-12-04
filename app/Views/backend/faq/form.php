<?= $this->extend('backend/layouts/main') ?>

<?php $isEdit = $faq !== null; ?>
<?php $action = $isEdit ? site_url('admin/faq/' . $faq['id'] . '/edit') : site_url('admin/faq/tambah'); ?>

<?= $this->section('content') ?>
<div class="card card-flush">
    <div class="card-body p-7 p-lg-10">
        <form method="post" action="<?= $action ?>">
            <?= csrf_field() ?>
            <div class="row g-5">
                <div class="col-lg-8">
                    <label class="form-label fw-semibold required" for="faq-question">Pertanyaan</label>
                    <input id="faq-question" type="text" name="question" class="form-control form-control-solid mb-5" maxlength="255" required value="<?= esc(old('question', $faq['question'] ?? '')) ?>">

                    <label class="form-label fw-semibold required" for="faq-answer">Jawaban</label>
                    <textarea id="faq-answer" name="answer" class="form-control form-control-solid" rows="8" maxlength="10000" required><?= esc(old('answer', $faq['answer'] ?? '')) ?></textarea>
                </div>
                <div class="col-lg-4">
                    <div class="card bg-light border-0 mb-5">
                        <div class="card-body p-5">
                            <label class="form-label fw-semibold" for="faq-category">Kategori</label>
                            <input id="faq-category" type="text" name="category" class="form-control form-control-solid mb-5" maxlength="100" value="<?= esc(old('category', $faq['category'] ?? 'Umum')) ?>">

                            <label class="form-label fw-semibold required" for="faq-status">Status</label>
                            <select id="faq-status" name="status" class="form-select form-select-solid mb-5" required>
                                <option value="pending" <?= old('status', $faq['status'] ?? 'draft') === 'pending' ? 'selected' : '' ?>>Menunggu</option>
                                <option value="published" <?= old('status', $faq['status'] ?? 'draft') === 'published' ? 'selected' : '' ?>>Terbit</option>
                                <option value="draft" <?= old('status', $faq['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>Draf</option>
                            </select>

                            <label class="form-label fw-semibold" for="faq-sort-order">Urutan tampil</label>
                            <input id="faq-sort-order" type="number" name="sort_order" class="form-control form-control-solid" min="0" step="1" value="<?= esc(old('sort_order', (string) ($faq['sort_order'] ?? 0))) ?>">
                            <div class="form-text">Urutan kecil ditampilkan lebih dahulu.</div>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan FAQ' ?></button>
                        <a href="<?= site_url('admin/faq') ?>" class="btn btn-light">Batal</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
