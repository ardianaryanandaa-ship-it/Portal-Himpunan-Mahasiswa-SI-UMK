<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<section class="portfolio-section" id="portfolio" aria-labelledby="portfolio-title">
    <div class="container position-relative">
        <nav class="portfolio-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= site_url('/') ?>">Beranda</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Galeri</span>
        </nav>

        <div class="portfolio-header">
            <div class="portfolio-heading-copy">
                <span class="portfolio-eyebrow">DOKUMENTASI &amp; JEJAK KARYA</span>
                <h1 id="portfolio-title">Semua dokumentasi</h1>
                <p>Momen kebersamaan, karya, dan pengalaman HIMA SI UMK.</p>
            </div>
        </div>

        <?php if ($galleries !== []): ?>
            <div class="row g-5 g-xl-6">
                <?php foreach ($galleries as $gallery): ?>
                    <?= view('frontend/gallery/card', ['gallery' => $gallery]) ?>
                <?php endforeach; ?>
            </div>
            <div class="mt-8"><?= $pager->links('galeri') ?></div>
        <?php else: ?>
            <div class="portfolio-empty-state">
                <span class="portfolio-empty-icon" aria-hidden="true"><i class="ki-duotone ki-picture fs-2x"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i></span>
                <h3>Galeri sedang disiapkan</h3>
                <p>Dokumentasi kegiatan HIMA SI akan ditampilkan di sini.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
