<!--begin::Gallery Section-->
<?php
$itemsList = ! empty($galleryItems) ? $galleryItems : (! empty($galleries) ? $galleries : []);
$galleryCount = $galleryCount ?? count($itemsList);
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
                <span class="portfolio-count"><?= esc($galleryCount) ?> dokumentasi</span>
            <?php endif; ?>
        </div>

        <?php if ($itemsList !== []): ?>
            <div class="row g-5 g-xl-6">
                <?php foreach ($itemsList as $item): ?>
                    <?= view('frontend/gallery/card', ['gallery' => $item, 'showCaptionToggle' => true]) ?>
                <?php endforeach; ?>
            </div>

            <?php if (! empty($hasMoreGalleries)): ?>
                <div class="portfolio-more">
                    <a href="<?= site_url('galeri') ?>" class="portfolio-more-button">
                        Lihat semua dokumentasi
                        <i class="ki-duotone ki-arrow-right fs-4"><span class="path1"></span><span class="path2"></span></i>
                    </a>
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
</script>
