<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<main class="recruitment-page organization-bph-page">
    <div class="container recruitment-container">
        <nav class="recruitment-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= site_url('/#team') ?>">Pengurus</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Badan Pengurus Harian</span>
        </nav>

        <section class="recruitment-hero organization-bph-hero" aria-labelledby="organization-bph-title">
            <div class="recruitment-hero-copy">
                <span class="recruitment-eyebrow">HIMA SI UMK <span aria-hidden="true">/</span> PENGURUS INTI</span>
                <h1 id="organization-bph-title">Badan Pengurus Harian</h1>
                <p>Susunan pengurus inti yang mengoordinasikan dan menggerakkan organisasi HIMA SI UMK.</p>
                <span class="organization-roster-count"><?= count($members) ?> pengurus aktif</span>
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

        <section class="organization-roster" aria-labelledby="organization-bph-roster-title">
            <div class="organization-roster-heading">
                <span class="organization-subheading-label">Susunan Pengurus</span>
                <h2 id="organization-bph-roster-title">Anggota Badan Pengurus Harian</h2>
                <p>Profil dan jabatan pengurus aktif HIMA SI UMK.</p>
            </div>

            <?php if ($members !== []): ?>
                <div class="row g-4 g-lg-5">
                <?php foreach ($members as $member): ?>
                    <div class="col-sm-6 col-lg-4">
                        <article class="organization-bph-card h-100">
                            <div class="organization-member-photo-wrap">
                                <?php if (! empty($member['photo'])): ?>
                                    <img
                                        src="<?= esc(base_url($member['photo']), 'attr') ?>"
                                        alt="Foto <?= esc($member['name'], 'attr') ?>"
                                        class="organization-member-photo"
                                        loading="lazy"
                                    >
                                <?php else: ?>
                                    <div class="organization-member-placeholder" aria-hidden="true">
                                        <?= esc(mb_strtoupper(mb_substr(trim($member['name']), 0, 1))) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="organization-member-content">
                                <span class="organization-member-position"><?= esc($member['position']) ?></span>
                                <h2 class="organization-member-name"><?= esc($member['name']) ?></h2>
                                <?php if (! empty($member['period'])): ?>
                                    <span class="organization-member-period">Periode <?= esc($member['period']) ?></span>
                                <?php endif; ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="organization-empty-state">
                    <span class="organization-empty-icon" aria-hidden="true">
                        <i class="ki-duotone ki-people fs-2x"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                    </span>
                    <h2 class="fs-5 fw-bold text-gray-900 mb-2">Data pengurus inti sedang disiapkan</h2>
                    <p class="text-muted mb-0">Informasi pengurus akan ditampilkan setelah diperbarui oleh pengelola.</p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>
<?= $this->endSection() ?>
