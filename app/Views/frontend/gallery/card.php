<?php
$cover = trim((string) ($gallery['image'] ?? $gallery['cover_image'] ?? $gallery['file_path'] ?? ''));
$imageUrl = base_url(ltrim($cover, '/'));
$title = $gallery['title'] ?? $gallery['gallery_title'] ?? 'Dokumentasi HIMA SI';
$caption = trim((string) ($gallery['caption'] ?? $gallery['description'] ?? ''));
$captionPreview = mb_strimwidth($caption, 0, 100, '...');
$hasLongCaption = mb_strlen($caption) > 100;
$showCaptionToggle = $showCaptionToggle ?? false;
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
                        <?php if ($hasLongCaption && $showCaptionToggle): ?>
                            <span class="gallery-card-caption-preview"><?= esc($captionPreview) ?></span>
                            <span class="gallery-card-caption-full" hidden><?= esc($caption) ?></span>
                        <?php else: ?>
                            <span><?= esc($hasLongCaption ? $captionPreview : $caption) ?></span>
                        <?php endif; ?>
                    </p>
                    <?php if ($hasLongCaption && $showCaptionToggle): ?>
                        <button type="button" class="gallery-card-caption-toggle" aria-expanded="false">Baca selengkapnya</button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </article>
</div>
