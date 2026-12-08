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
                <h2 id="recruitment-process-title">Prosesnya sederhana dan transparan</h2>
                <p>Ikuti tiga langkah berikut untuk mengajukan pendaftaran.</p>
            </div>
            <ol class="recruitment-steps">
                <li class="recruitment-step">
                    <span class="recruitment-step-number">01</span>
                    <div>
                        <h3>Pilih periode</h3>
                        <p>Pilih periode yang sedang dibuka atau yang akan datang.</p>
                    </div>
                </li>
                <li class="recruitment-step">
                    <span class="recruitment-step-number">02</span>
                    <div>
                        <h3>Lengkapi pendaftaran</h3>
                        <p>Baca persyaratan, isi data dengan benar, lalu kirim formulir.</p>
                    </div>
                </li>
                <li class="recruitment-step">
                    <span class="recruitment-step-number">03</span>
                    <div>
                        <h3>Ikuti proses seleksi</h3>
                        <p>Pengurus akan menghubungi Anda melalui kontak yang didaftarkan.</p>
                    </div>
                </li>
            </ol>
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
                <div class="row g-5">
                    <?php foreach ($periods as $period): ?>
                        <?php
                        $isOpen = $period['start_date'] <= date('Y-m-d');
                        $description = trim(strip_tags((string) ($period['description'] ?? '')));
                        $dateRange = date('d/m/Y', strtotime($period['start_date'])) . ' - ' . date('d/m/Y', strtotime($period['end_date']));
                        ?>
                        <div class="col-lg-6">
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
<?= $this->endSection() ?>
