<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<main class="recruitment-page">
    <div class="container recruitment-container">
        <nav class="recruitment-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= site_url('/#programs') ?>">Program</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Open Recruitment</span>
        </nav>

        <section class="recruitment-hero" aria-labelledby="recruitment-title">
            <div class="recruitment-hero-copy">
                <span class="recruitment-eyebrow">HIMA SI UMK <span aria-hidden="true">/</span> PENERIMAAN PENGURUS</span>
                <h1 id="recruitment-title">Tumbuh bersama.<br>Berikan dampak nyata.</h1>
                <p>
                    Temukan informasi periode pendaftaran pengurus HIMA SI. Pelajari ketentuan dan tahapan seleksi sebelum mengirimkan lamaran.
                </p>
            </div>
            <div class="recruitment-hero-art" aria-hidden="true">
                <div class="recruitment-hero-orbit recruitment-hero-orbit-one"></div>
                <div class="recruitment-hero-orbit recruitment-hero-orbit-two"></div>
                <div class="recruitment-hero-icon">
                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="32" cy="19" r="8"></circle>
                        <path d="M15 54v-5c0-9 7-16 17-16s17 7 17 16v5"></path>
                        <circle cx="13" cy="27" r="6"></circle>
                        <path d="M5 51v-3c0-6 4-11 10-13"></path>
                        <circle cx="51" cy="27" r="6"></circle>
                        <path d="M59 51v-3c0-6-4-11-10-13"></path>
                    </svg>
                </div>
            </div>
        </section>

        <?php if ($message = session()->getFlashdata('recruitment_success')): ?>
            <div class="alert alert-success recruitment-success" role="status">
                <i class="ki-duotone ki-check-circle fs-2 me-3" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                <span><?= esc($message) ?></span>
            </div>
        <?php endif; ?>

        <section class="recruitment-process" aria-labelledby="recruitment-process-title">
            <div class="recruitment-section-heading">
                <span class="recruitment-section-kicker">LANGKAH PENDAFTARAN</span>
                <h2 id="recruitment-process-title">Tahapan pendaftaran</h2>
                <p>Silakan ikuti tahapan berikut untuk melengkapi pendaftaran dan memantau proses seleksi.</p>
            </div>
            <ol class="recruitment-steps">
                <li class="recruitment-step">
                    <span class="recruitment-step-number">01</span>
                    <div>
                        <h3>Pilih periode pendaftaran</h3>
                        <p>Tinjau periode yang tersedia, kemudian pilih periode yang sesuai.</p>
                    </div>
                </li>
                <li class="recruitment-step">
                    <span class="recruitment-step-number">02</span>
                    <div>
                        <h3>Lengkapi formulir pendaftaran</h3>
                        <p>Isi seluruh informasi yang diminta dengan benar serta unggah CV dan KTM sesuai persyaratan.</p>
                    </div>
                </li>
                <li class="recruitment-step">
                    <span class="recruitment-step-number">03</span>
                    <div>
                        <h3>Pantau status seleksi</h3>
                        <p>Gunakan fitur cek status dengan NIM yang telah didaftarkan untuk mengetahui perkembangan seleksi.</p>
                    </div>
                </li>
            </ol>
        </section>

        <section class="recruitment-status-check" aria-labelledby="recruitment-status-title">
            <div class="recruitment-status-check-copy">
                <span class="recruitment-section-kicker">INFORMASI STATUS PENDAFTARAN</span>
                <h2 id="recruitment-status-title">Pemantauan status seleksi</h2>
                <p>Masukkan Nomor Induk Mahasiswa (NIM) yang tercantum pada formulir pendaftaran untuk mengetahui perkembangan seleksi.</p>
            </div>
            <form method="post" action="<?= site_url('rekrutmen/cek-status') ?>" class="recruitment-status-form">
                <?= csrf_field() ?>
                <label for="recruitment-status-nim" class="form-label fw-semibold">Nomor Induk Mahasiswa (NIM)</label>
                <div class="input-group">
                    <input
                        id="recruitment-status-nim"
                        name="nim"
                        type="text"
                        inputmode="numeric"
                        pattern="20[0-9]{2}53[0-9]{3}"
                        minlength="9"
                        maxlength="9"
                        class="form-control form-control-solid <?= ! empty($statusMessage) ? 'is-invalid' : '' ?>"
                        placeholder="Masukkan NIM terdaftar"
                        value="<?= esc($statusNim ?? '') ?>"
                        required
                    >
                    <button type="submit" class="btn btn-primary">Periksa Status</button>
                </div>
            </form>

            <?php if (! empty($statusMessage)): ?>
                <div class="alert alert-danger recruitment-status-message mb-0" role="alert"><?= esc($statusMessage) ?></div>
            <?php endif; ?>

            <?php if (! empty($statusResults)): ?>
                <div class="recruitment-status-results" role="status" aria-live="polite">
                    <?php
                    $statusColors = [
                        'pending' => 'warning',
                        'document_review' => 'info',
                        'interview' => 'primary',
                        'accepted' => 'success',
                        'rejected' => 'danger',
                    ];
                    ?>
                    <?php foreach ($statusResults as $statusResult): ?>
                        <div class="recruitment-status-result">
                            <div>
                                <span class="recruitment-status-result-label">Periode pendaftaran</span>
                                <strong><?= esc(mb_convert_case((string) $statusResult['period_title'], MB_CASE_TITLE, 'UTF-8')) ?></strong>
                            </div>
                            <span class="badge badge-light-<?= esc($statusColors[$statusResult['status']] ?? 'secondary') ?> fs-7">
                                <?= esc($applicationStatuses[$statusResult['status']] ?? ucfirst($statusResult['status'])) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="recruitment-periods" aria-labelledby="recruitment-periods-title">
            <div class="recruitment-periods-heading">
                <div>
                    <span class="recruitment-section-kicker">PELUANG BERGABUNG</span>
                    <h2 id="recruitment-periods-title">Periode pendaftaran</h2>
                    <p>Pilih periode untuk melihat detail, persyaratan, dan formulir pendaftarannya.</p>
                </div>
                <?php if ($periods !== []): ?>
                    <span class="recruitment-period-count"><?= count($periods) ?> periode tersedia</span>
                <?php endif; ?>
            </div>

            <?php if ($periods !== []): ?>
                <div class="row g-5 justify-content-center">
                    <?php foreach ($periods as $period): ?>
                        <?php
                        $isOpen = $period['start_date'] <= date('Y-m-d');
                        $descriptionHtml = (string) ($period['description'] ?? '');
                        $descriptionParts = preg_split(
                            '/<h[2-4]\b[^>]*>\s*Persyaratan\s*<\/h[2-4]>/i',
                            $descriptionHtml,
                            2
                        );
                        $descriptionHtml = $descriptionParts[0] ?? $descriptionHtml;
                        $descriptionText = preg_replace(
                            '/<\/?(?:p|h[1-6]|li|div|br|hr)\b[^>]*>/i',
                            ' ',
                            $descriptionHtml
                        ) ?? $descriptionHtml;
                        $description = html_entity_decode(
                            strip_tags($descriptionText),
                            ENT_QUOTES | ENT_HTML5,
                            'UTF-8'
                        );
                        $description = trim(preg_replace('/\s+/', ' ', $description) ?? $description);
                        $dateRange = date('d/m/Y', strtotime($period['start_date'])) . ' - ' . date('d/m/Y', strtotime($period['end_date']));
                        ?>
                        <div class="col-12 col-md-8 col-lg-6">
                            <article class="recruitment-period-card <?= $isOpen ? 'is-open' : 'is-upcoming' ?>">
                                <div class="recruitment-period-card-top">
                                    <span class="recruitment-status <?= $isOpen ? 'status-open' : 'status-upcoming' ?>">
                                        <span class="recruitment-status-dot" aria-hidden="true"></span>
                                        <?= $isOpen ? 'Pendaftaran dibuka' : 'Segera dibuka' ?>
                                    </span>
                                    <span class="recruitment-period-label">HIMA SI UMK</span>
                                </div>
                                <h3><?= esc($period['title']) ?></h3>
                                <p class="recruitment-period-description">
                                    <?= $description !== ''
                                        ? esc(mb_strimwidth($description, 0, 180, '...'))
                                        : 'Baca informasi lengkap dan persyaratan sebelum mengajukan pendaftaran.' ?>
                                </p>

                                <div class="recruitment-period-meta">
                                    <div class="recruitment-meta-icon" aria-hidden="true">
                                        <i class="ki-duotone ki-calendar fs-4"><span class="path1"></span><span class="path2"></span></i>
                                    </div>
                                    <div>
                                        <span class="recruitment-meta-label">Masa pendaftaran</span>
                                        <span class="recruitment-meta-value"><?= esc($dateRange) ?></span>
                                    </div>
                                    <?php if (! empty($period['quota'])): ?>
                                        <div class="recruitment-meta-quota">
                                            <span class="recruitment-meta-label">Kuota</span>
                                            <span class="recruitment-meta-value"><?= (int) $period['quota'] ?> orang</span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <a href="<?= site_url('rekrutmen/' . rawurlencode($period['slug'])) ?>" class="recruitment-period-link">
                                    <?= $isOpen ? 'Lihat detail &amp; daftar' : 'Lihat informasi periode' ?>
                                    <i class="ki-duotone ki-arrow-right fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                </a>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="recruitment-empty-state">
                    <div class="recruitment-empty-icon" aria-hidden="true">
                        <i class="ki-duotone ki-calendar fs-2tx"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                    <h3>Belum ada periode pendaftaran</h3>
                    <p>Informasi open recruitment akan ditampilkan di halaman ini saat periode baru diterbitkan.</p>
                    <a href="<?= site_url('/#programs') ?>" class="btn btn-light-primary">Kembali ke Program</a>
                </div>
            <?php endif; ?>
        </section>

        <p class="recruitment-help">
            Butuh bantuan? <a href="<?= esc(config('Organization')->whatsappUrl(), 'attr') ?>" target="_blank" rel="noopener">Hubungi pengurus HIMA SI melalui WhatsApp</a>.
        </p>
    </div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var nimInput = document.getElementById('recruitment-status-nim');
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
