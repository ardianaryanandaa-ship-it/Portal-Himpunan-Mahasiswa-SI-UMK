<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<main class="recruitment-page organization-division-page">
    <div class="container recruitment-container">
        <nav class="recruitment-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= site_url('/#team') ?>">Pengurus</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?= esc($division['name']) ?></span>
        </nav>

        <section class="recruitment-hero organization-division-hero" aria-labelledby="division-title">
            <div class="recruitment-hero-copy">
                <span class="recruitment-eyebrow">HIMA SI UMK <span aria-hidden="true">/</span> DEPARTEMEN</span>
                <h1 id="division-title"><?= esc($division['name']) ?></h1>
                <?php if (! empty($division['description'])): ?>
                    <p><?= esc($division['description']) ?></p>
                <?php endif; ?>
                <span class="organization-roster-count"><?= count($members) ?> anggota aktif</span>
            </div>
            <div class="recruitment-hero-art organization-division-hero-art" aria-hidden="true">
                <?php if (! empty($division['poster_image'])): ?>
                    <img
                        src="<?= esc(base_url($division['poster_image']), 'attr') ?>"
                        alt=""
                        class="organization-division-hero-poster"
                    >
                <?php else: ?>
                    <div class="recruitment-hero-orbit recruitment-hero-orbit-one"></div>
                    <div class="recruitment-hero-orbit recruitment-hero-orbit-two"></div>
                    <div class="recruitment-hero-icon">
                        <i class="ki-duotone ki-people fs-2x"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="organization-roster" aria-labelledby="division-roster-title">
            <div class="organization-roster-heading">
                <span class="organization-subheading-label">Susunan Pengurus</span>
                <h2 id="division-roster-title">Anggota <?= esc($division['name']) ?></h2>
                <p>Profil dan jabatan anggota aktif departemen <?= esc($division['name']) ?>.</p>
            </div>

            <?php if ($members !== []): ?>
                <div class="row g-4 g-lg-5">
                    <?php foreach ($members as $member): ?>
                        <div class="col-sm-6 col-lg-4">
                            <article class="organization-member-card h-100">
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
                    <h2 class="fs-5 fw-bold text-gray-900 mb-2">Belum ada anggota aktif</h2>
                    <p class="text-muted mb-0">Informasi anggota departemen ini akan ditampilkan setelah diperbarui oleh pengelola.</p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>
<?= $this->endSection() ?>
