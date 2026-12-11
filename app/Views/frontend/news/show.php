<?= $this->extend('frontend/layouts/main') ?>

<?php
$publishedAt = strtotime((string) ($newsItem['published_at'] ?? ''));
$newsMonths = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$publishedDate = $publishedAt
    ? date('j', $publishedAt) . ' ' . $newsMonths[(int) date('n', $publishedAt)] . ' ' . date('Y', $publishedAt)
    : '';
?>

<?= $this->section('content') ?>
<main class="news-article-page py-8 py-lg-15">
    <div class="container news-article-container">
        <nav class="news-article-breadcrumb mb-6" aria-label="Breadcrumb">
            <a href="<?= site_url('/') ?>">Beranda</a>
            <i class="ki-duotone ki-arrow-right fs-7" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
            <a href="<?= site_url('/#news') ?>">Berita</a>
            <i class="ki-duotone ki-arrow-right fs-7" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
            <span aria-current="page"><?= esc($newsItem['title']) ?></span>
        </nav>

        <article class="news-article-card">
            <header class="news-article-hero">
                <div class="news-article-hero-copy">
                    <span class="news-article-eyebrow">BERITA HIMA SI UMK</span>
                    <h1 class="news-article-title"><?= esc($newsItem['title']) ?></h1>
                    <?php if ($publishedDate !== ''): ?>
                        <div class="news-article-meta">
                            <span>
                                <svg class="news-article-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3.5" y="5" width="17" height="16" rx="2"></rect>
                                    <path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17M8 13h.01M12 13h.01M16 13h.01M8 16.5h.01M12 16.5h.01"></path>
                                </svg>
                                Dipublikasikan <?= esc($publishedDate) ?>
                            </span>
                            <span>
                                <svg class="news-article-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="8" r="3.25"></circle>
                                    <path d="M5 20a7 7 0 0 1 14 0"></path>
                                </svg>
                                Tim Himpunan
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            </header>

            <div class="news-article-body">
                <div class="news-article-layout">
                    <div class="news-article-main">
                        <?php if (! empty($images)): ?>
                            <figure id="newsGallery<?= (int) $newsItem['id'] ?>" class="carousel slide news-article-gallery mb-8" data-bs-touch="true" tabindex="0" aria-label="Galeri gambar berita">
                                <?php if (count($images) > 1): ?>
                                    <div class="carousel-indicators">
                                        <?php foreach ($images as $index => $image): ?>
                                            <button type="button" data-bs-target="#newsGallery<?= (int) $newsItem['id'] ?>" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-current="<?= $index === 0 ? 'true' : 'false' ?>" aria-label="Gambar <?= $index + 1 ?>"></button>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="carousel-inner rounded">
                                    <?php foreach ($images as $index => $image): ?>
                                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                            <img src="<?= esc(base_url(ltrim($image, '/')), 'attr') ?>" alt="<?= esc($newsItem['title'] . ' - gambar ' . ($index + 1), 'attr') ?>">
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <?php if (count($images) > 1): ?>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#newsGallery<?= (int) $newsItem['id'] ?>" data-bs-slide="prev" aria-label="Gambar sebelumnya">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#newsGallery<?= (int) $newsItem['id'] ?>" data-bs-slide="next" aria-label="Gambar berikutnya">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    </button>
                                <?php endif; ?>
                            </figure>
                        <?php endif; ?>

                        <?php if (! empty($newsItem['excerpt'])): ?>
                            <p class="news-detail-lead mb-8"><?= nl2br(esc($newsItem['excerpt'])) ?></p>
                        <?php endif; ?>

                        <div class="news-detail-content">
                            <?= \App\Libraries\HtmlSanitizer::clean((string) $newsItem['content']) ?>
                        </div>

                        <a href="<?= site_url('/#news') ?>" class="news-article-back">
                            <i class="ki-duotone ki-arrow-left fs-5 me-2" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                            Kembali ke daftar berita
                        </a>
                    </div>

                </div>
            </div>
        </article>
    </div>
</main>
<?= $this->endSection() ?>
