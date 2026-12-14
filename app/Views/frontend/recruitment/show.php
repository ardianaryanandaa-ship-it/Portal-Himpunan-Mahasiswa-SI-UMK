<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<?php
$periodContent = (string) ($period['description'] ?? '');
$periodRequirements = trim((string) ($period['requirements'] ?? ''));
if (
    $periodRequirements !== ''
    && ! preg_match('/<h[2-4]\b[^>]*>\s*Persyaratan\s*<\/h[2-4]>/i', $periodContent)
) {
    $periodContent .= ($periodContent !== '' ? '<hr>' : '') . '<h3>Persyaratan</h3>' . $periodRequirements;
}
$periodContent = \App\Libraries\HtmlSanitizer::clean($periodContent);
$periodContent = preg_replace(
    '/<p\b[^>]*>(?:\s|&nbsp;|&#160;|&#xA0;|<br\s*\/?>)*<\/p>/i',
    '',
    $periodContent
) ?? $periodContent;
?>
<main class="py-10 py-lg-20">
    <div class="container">
        <a href="<?= site_url('rekrutmen') ?>" class="text-primary fw-semibold mb-6 d-inline-block">&larr; Kembali ke daftar periode</a>

        <?php if ($message = session()->getFlashdata('recruitment_error')): ?>
            <div class="alert alert-danger" role="alert"><?= esc($message) ?></div>
        <?php endif; ?>
        <?php $errors = session()->getFlashdata('recruitment_errors') ?? []; ?>
        <?php if ($errors !== []): ?>
            <div class="alert alert-danger" role="alert">
                <strong>Mohon periksa kembali formulir:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="row g-8">
            <div class="col-lg-5">
                <div class="card card-flush h-100 border border-gray-200">
                    <div class="card-body p-8">
                        <span class="badge badge-light-primary mb-4">Open Recruitment HIMA SI</span>
                        <h1 class="fs-2x fw-bold text-gray-900 mb-4"><?= esc($period['title']) ?></h1>
                        <div class="text-muted mb-5">
                            <?= esc(date('d/m/Y', strtotime($period['start_date']))) ?>
                            &ndash; <?= esc(date('d/m/Y', strtotime($period['end_date']))) ?>
                        </div>
                        <?php if (! empty($period['quota'])): ?>
                            <p class="text-gray-700"><strong>Kuota:</strong> <?= (int) $period['quota'] ?> pendaftar</p>
                        <?php endif; ?>
                        <?php if (trim($periodContent) !== ''): ?>
                            <h2 class="fs-5 fw-bold mt-6">Deskripsi dan persyaratan</h2>
                            <div class="text-gray-700 recruitment-period-content"><?= $periodContent ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card card-flush border border-gray-200">
                    <div class="card-body p-8">
                        <h2 class="fs-3 fw-bold text-gray-900 mb-2">Formulir pendaftaran</h2>
                        <p class="text-muted mb-6">Isi data dengan benar. Pendaftaran ini untuk menjadi pengurus HIMA SI secara umum, tanpa memilih divisi.</p>

                        <?php if ($isOpen): ?>
                            <form method="post" action="<?= site_url('rekrutmen/' . rawurlencode($period['slug'])) ?>" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="recruitment-name" class="form-label required">Nama lengkap</label>
                                        <input id="recruitment-name" name="name" class="form-control form-control-solid" maxlength="150" required value="<?= esc(old('name')) ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="recruitment-nim" class="form-label required">NIM</label>
                                        <input
                                            id="recruitment-nim"
                                            name="nim"
                                            type="text"
                                            inputmode="numeric"
                                            pattern="20[0-9]{2}53[0-9]{3}"
                                            minlength="9"
                                            maxlength="9"
                                            class="form-control form-control-solid <?= isset($errors['nim']) ? 'is-invalid' : '' ?>"
                                            required
                                            value="<?= esc(old('nim')) ?>"
                                        >
                                        <?php if (isset($errors['nim'])): ?>
                                            <div class="invalid-feedback"><?= esc($errors['nim']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="recruitment-email" class="form-label required">Email</label>
                                        <input id="recruitment-email" name="email" type="email" class="form-control form-control-solid" maxlength="150" required value="<?= esc(old('email')) ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="recruitment-phone" class="form-label required">Nomor WhatsApp</label>
                                        <input id="recruitment-phone" name="phone" type="tel" class="form-control form-control-solid" maxlength="30" required value="<?= esc(old('phone')) ?>">
                                    </div>
                                    <div class="col-12">
                                        <label for="recruitment-study-program" class="form-label required">Program studi</label>
                                        <input id="recruitment-study-program" name="study_program" class="form-control form-control-solid" maxlength="100" required value="<?= esc(old('study_program', 'Sistem Informasi')) ?>">
                                    </div>
                                    <div class="col-12">
                                        <label for="recruitment-motivation" class="form-label required">Motivasi bergabung</label>
                                        <textarea id="recruitment-motivation" name="motivation" class="form-control form-control-solid" rows="5" minlength="20" maxlength="5000" required><?= esc(old('motivation')) ?></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label for="recruitment-cv" class="form-label required">CV (PDF/DOC/DOCX maks. 5 MB)</label>
                                        <input id="recruitment-cv" name="cv" type="file" class="form-control form-control-solid" accept=".pdf,.doc,.docx" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="recruitment-ktm" class="form-label required">Kartu Tanda Mahasiswa (JPG/PNG/WEBP/PDF maks. 5 MB)</label>
                                        <input id="recruitment-ktm" name="ktm" type="file" class="form-control form-control-solid" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-text">CV dan KTM wajib diunggah. Data pendaftaran hanya digunakan untuk proses seleksi open recruitment.</div>
                                        <button type="submit" class="btn btn-primary mt-4">Kirim pendaftaran</button>
                                    </div>
                                </div>
                            </form>
                        <?php elseif ($period['start_date'] > date('Y-m-d')): ?>
                            <div class="alert alert-primary mb-0">Pendaftaran dibuka mulai <?= esc(date('d/m/Y', strtotime($period['start_date']))) ?>.</div>
                        <?php else: ?>
                            <div class="alert alert-secondary mb-0">Pendaftaran periode ini telah ditutup.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var nimInput = document.getElementById('recruitment-nim');
    if (!nimInput) return;

    var nimPattern = /^20[0-9]{2}53[0-9]{3}$/;
    function validateNim() {
        var isValid = nimPattern.test(nimInput.value);
        nimInput.classList.toggle('is-invalid', nimInput.value !== '' && !isValid);
        nimInput.setCustomValidity(isValid ? '' : 'NIM tidak valid.');
    }

    nimInput.addEventListener('input', validateNim);
    nimInput.addEventListener('blur', validateNim);
});
</script>
<?= $this->endSection() ?>
