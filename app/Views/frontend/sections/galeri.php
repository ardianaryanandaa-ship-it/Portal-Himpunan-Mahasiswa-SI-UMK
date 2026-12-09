<!--begin::Gallery Section-->
<?php
$itemsList = ! empty($galleryItems) ? $galleryItems : (! empty($galleries) ? $galleries : []);
$initialItems = ! empty($itemsList) ? array_slice($itemsList, 0, 8) : [];
$remainingItems = ! empty($itemsList) && count($itemsList) > 8 ? array_slice($itemsList, 8) : [];

$renderGalleryCard = static function ($gallery) {
    $cover = trim((string) ($gallery['image'] ?? $gallery['cover_image'] ?? $gallery['file_path'] ?? ''));
    $imageUrl = base_url(ltrim($cover, '/'));
    $title = $gallery['title'] ?? $gallery['gallery_title'] ?? 'Dokumentasi HIMA SI';
    $caption = trim((string) ($gallery['caption'] ?? $gallery['description'] ?? ''));
    $captionPreview = mb_strimwidth($caption, 0, 100, '...');
    $hasLongCaption = mb_strlen($caption) > 100;
    ?>
    <div class="col-sm-6 col-lg-4 col-xl-3">
        <article class="gallery-card h-100">
            <?php if ($cover !== ''): ?>
                <div class="gallery-card-media">
                    <a href="<?= esc($imageUrl, 'attr') ?>" class="gallery-card-image-link" data-fslightbox="landing-gallery" aria-label="Perbesar foto: <?= esc($title, 'attr') ?>">
                        <img src="<?= esc($imageUrl, 'attr') ?>" alt="<?= esc($title, 'attr') ?>" class="gallery-card-image" loading="lazy" decoding="async">
                        <span class="gallery-card-image-action">Lihat foto <span aria-hidden="true">&rarr;</span></span>
                    </a>
                </div>
            <?php else: ?>
                <div class="gallery-card-media gallery-card-placeholder" role="img" aria-label="Foto galeri belum tersedia">
                    <i class="ki-duotone ki-picture fs-3x text-muted"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                </div>
            <?php endif; ?>
            <div class="gallery-card-body">
                <h3 class="gallery-card-title"><?= esc($title) ?></h3>
                <?php if (! empty($gallery['event_date'])): ?>
                    <span class="gallery-card-date"><?= esc(date('d M Y', strtotime($gallery['event_date']))) ?></span>
                <?php endif; ?>
                <?php if ($caption !== ''): ?>
                    <div class="gallery-card-caption-content">
                        <p class="gallery-card-caption">
                            <?php if ($hasLongCaption): ?>
                                <span class="gallery-card-caption-preview"><?= esc($captionPreview) ?></span>
                                <span class="gallery-card-caption-full" hidden><?= esc($caption) ?></span>
                            <?php else: ?>
                                <span><?= esc($caption) ?></span>
                            <?php endif; ?>
                        </p>
                        <?php if ($hasLongCaption): ?>
                            <button type="button" class="gallery-card-caption-toggle" aria-expanded="false">Baca selengkapnya</button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    </div>
    <?php
};
?>
<section class="portfolio-section" id="portfolio" aria-labelledby="portfolio-title">
    <div class="container position-relative">
        <div class="portfolio-header">
            <div class="portfolio-heading-copy">
                <span class="portfolio-eyebrow">DOKUMENTASI &amp; JEJAK KARYA</span>
                <h2 id="portfolio-title">Cerita di balik setiap kegiatan</h2>
                <p>Momen kebersamaan, karya, dan pengalaman HIMA SI yang terangkum dalam satu galeri.</p>
            </div>
            <?php if (! empty($itemsList)): ?>
                <span class="portfolio-count"><?= esc(count($itemsList)) ?> dokumentasi</span>
            <?php endif; ?>
        </div>

        <?php if (! empty($initialItems)): ?>
            <div class="row g-5 g-xl-6">
                <?php foreach ($initialItems as $item): ?>
                    <?php $renderGalleryCard($item); ?>
                <?php endforeach; ?>
            </div>

            <?php if (! empty($remainingItems)): ?>
                <div class="collapse" id="moreGalleriesCollapse">
                    <div class="row g-5 g-xl-6 mt-0">
                        <?php foreach ($remainingItems as $item): ?>
                            <?php $renderGalleryCard($item); ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="portfolio-more">
                    <button type="button" class="portfolio-more-button" id="btnToggleMoreGalleries" data-bs-toggle="collapse" data-bs-target="#moreGalleriesCollapse" aria-expanded="false" aria-controls="moreGalleriesCollapse">
                        <span class="btn-text">Lihat galeri lainnya</span>
                        <i class="ki-duotone ki-down fs-4"><span class="path1"></span><span class="path2"></span></i>
                    </button>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="portfolio-empty-state">
                <span class="portfolio-empty-icon" aria-hidden="true"><i class="ki-duotone ki-picture fs-2x"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i></span>
                <h3>Galeri sedang disiapkan</h3>
                <p>Dokumentasi kegiatan HIMA SI akan ditampilkan di sini.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
<!--end::Gallery Section-->

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', function (event) {
        const toggle = event.target.closest('.gallery-card-caption-toggle');
        if (!toggle) {
            return;
        }

        const captionContent = toggle.closest('.gallery-card-caption-content');
        const caption = captionContent.querySelector('.gallery-card-caption');
        const preview = captionContent.querySelector('.gallery-card-caption-preview');
        const full = captionContent.querySelector('.gallery-card-caption-full');
        const expanded = toggle.getAttribute('aria-expanded') === 'true';

        preview.hidden = !expanded;
        full.hidden = expanded;
        caption.classList.toggle('is-expanded', !expanded);
        toggle.setAttribute('aria-expanded', String(!expanded));
        toggle.textContent = expanded ? 'Baca selengkapnya' : 'Lebih sedikit';
    });

    const btnToggleGalleries = document.getElementById('btnToggleMoreGalleries');
    const collapseGalleriesEl = document.getElementById('moreGalleriesCollapse');
    if (btnToggleGalleries && collapseGalleriesEl) {
        collapseGalleriesEl.addEventListener('show.bs.collapse', function () {
            btnToggleGalleries.innerHTML = '<span class="btn-text">Sembunyikan galeri</span><i class="ki-duotone ki-up fs-4"><span class="path1"></span><span class="path2"></span></i>';
            if (typeof refreshFsLightbox === 'function') {
                refreshFsLightbox();
            }
        });
        collapseGalleriesEl.addEventListener('hide.bs.collapse', function () {
            btnToggleGalleries.innerHTML = '<span class="btn-text">Lihat galeri lainnya</span><i class="ki-duotone ki-down fs-4"><span class="path1"></span><span class="path2"></span></i>';
        });
    }
});
</script>
