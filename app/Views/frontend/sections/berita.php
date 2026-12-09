<!--begin::News Section-->
<?php
$newsMonths = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
];
$formatNewsDate = static function ($value) use ($newsMonths): string {
    if (empty($value)) {
        return '';
    }

    $timestamp = strtotime((string) $value);
    if ($timestamp === false) {
        return '';
    }

    return date('j', $timestamp) . ' ' . $newsMonths[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
};
$initialNews = ! empty($news) ? array_slice($news, 0, 3) : [];
$remainingNews = ! empty($news) && count($news) > 3 ? array_slice($news, 3) : [];
?>
<div class="py-10 py-lg-20 bg-light" id="news">
    <!--begin::Container-->
    <div class="container">
        <!--begin::Heading-->
        <div class="text-center mb-12">
            <!--begin::Badge-->
            <span class="badge badge-light-primary fs-7 fw-bold mb-3 px-4 py-2 text-uppercase">
                Kabar &amp; Informasi
            </span>
            <!--end::Badge-->

            <!--begin::Title-->
            <h2 class="fs-2hx text-gray-900 mb-5" data-kt-scroll-offset="{default: 100, lg: 150}">
                Berita &amp; Artikel Terkini
            </h2>
            <!--end::Title-->

            <!--begin::Description-->
            <div class="fs-5 text-muted fw-semibold max-w-700px mx-auto">
                Update terkini mengenai kegiatan organisasi, prestasi mahasiswa, dan informasi penting di lingkungan Sistem Informasi UMK.
            </div>
            <!--end::Description-->
        </div>
        <!--end::Heading-->

        <!--begin::Row News-->
        <?php if (! empty($initialNews)): ?>
            <!-- 3 Berita Utama Teratas -->
            <div class="row g-8">
                <?php foreach ($initialNews as $newsItem): ?>
                    <?php
                    $thumbnail = trim((string) ($newsItem['thumbnail'] ?? ''));
                    $excerpt = trim((string) ($newsItem['excerpt'] ?? ''));
                    if ($excerpt === '') {
                        $excerpt = mb_substr(strip_tags((string) $newsItem['content']), 0, 180);
                    }
                    $newsUrl = site_url('berita/' . rawurlencode((string) $newsItem['slug']));
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <article class="news-list-card h-100">
                            <div class="news-card-image">
                                <?php if ($thumbnail !== ''): ?>
                                    <a href="<?= esc($newsUrl, 'attr') ?>">
                                        <img src="<?= esc(base_url(ltrim($thumbnail, '/')), 'attr') ?>" alt="<?= esc($newsItem['title'], 'attr') ?>">
                                    </a>
                                <?php else: ?>
                                    <div class="news-card-image-placeholder" role="img" aria-label="Foto berita belum tersedia">
                                        <i class="ki-duotone ki-picture fs-3x text-muted"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="news-card-body">
                                <div>
                                    <div class="news-card-meta">
                                        <span class="news-card-category">Berita</span>
                                        <time><?= esc($formatNewsDate($newsItem['published_at'] ?? null)) ?></time>
                                    </div>
                                    <h3 class="news-card-title">
                                        <a href="<?= esc($newsUrl, 'attr') ?>"><?= esc($newsItem['title']) ?></a>
                                    </h3>
                                    <p class="news-card-excerpt"><?= nl2br(esc($excerpt)) ?><?= mb_strlen($excerpt) >= 180 ? '...' : '' ?></p>
                                </div>
                                <a href="<?= esc($newsUrl, 'attr') ?>" class="news-card-link">
                                    Baca Selengkapnya
                                    <i class="ki-duotone ki-arrow-right fs-5 ms-2"><span class="path1"></span><span class="path2"></span></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (! empty($remainingNews)): ?>
                <!-- Berita Tambahan yang Terbuka ke Bawah Saat Diklik -->
                <div class="collapse" id="moreNewsCollapse">
                    <div class="row g-8 mt-1">
                        <?php foreach ($remainingNews as $newsItem): ?>
                            <?php
                            $thumbnail = trim((string) ($newsItem['thumbnail'] ?? ''));
                            $excerpt = trim((string) ($newsItem['excerpt'] ?? ''));
                            if ($excerpt === '') {
                                $excerpt = mb_substr(strip_tags((string) $newsItem['content']), 0, 180);
                            }
                            $newsUrl = site_url('berita/' . rawurlencode((string) $newsItem['slug']));
                            ?>
                            <div class="col-lg-4 col-md-6">
                                <article class="news-list-card h-100">
                                    <div class="news-card-image">
                                        <?php if ($thumbnail !== ''): ?>
                                            <a href="<?= esc($newsUrl, 'attr') ?>">
                                                <img src="<?= esc(base_url(ltrim($thumbnail, '/')), 'attr') ?>" alt="<?= esc($newsItem['title'], 'attr') ?>">
                                            </a>
                                        <?php else: ?>
                                            <div class="news-card-image-placeholder" role="img" aria-label="Foto berita belum tersedia">
                                                <i class="ki-duotone ki-picture fs-3x text-muted"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="news-card-body">
                                        <div>
                                            <div class="news-card-meta">
                                                <span class="news-card-category">Berita</span>
                                                <time><?= esc($formatNewsDate($newsItem['published_at'] ?? null)) ?></time>
                                            </div>
                                            <h3 class="news-card-title">
                                                <a href="<?= esc($newsUrl, 'attr') ?>"><?= esc($newsItem['title']) ?></a>
                                            </h3>
                                            <p class="news-card-excerpt"><?= nl2br(esc($excerpt)) ?><?= mb_strlen($excerpt) >= 180 ? '...' : '' ?></p>
                                        </div>
                                        <a href="<?= esc($newsUrl, 'attr') ?>" class="news-card-link">
                                            Baca Selengkapnya
                                            <i class="ki-duotone ki-arrow-right fs-5 ms-2"><span class="path1"></span><span class="path2"></span></i>
                                        </a>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tombol Buka/Tutup Berita Lainnya ke Bawah -->
                <div class="text-center mt-12">
                    <button type="button" class="btn btn-primary px-8 py-3" id="btnToggleMoreNews" data-bs-toggle="collapse" data-bs-target="#moreNewsCollapse" aria-expanded="false" aria-controls="moreNewsCollapse">
                        <span class="btn-text">Lihat Berita Lainnya</span>
                        <i class="ki-duotone ki-down fs-4 ms-2"><span class="path1"></span><span class="path2"></span></i>
                    </button>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <p class="text-center text-muted mb-0">Belum ada berita yang diterbitkan.</p>
        <?php endif; ?>
        <!--end::Row News-->
    </div>
    <!--end::Container-->
</div>
<!--end::News Section-->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnToggle = document.getElementById('btnToggleMoreNews');
    const collapseEl = document.getElementById('moreNewsCollapse');
    if (btnToggle && collapseEl) {
        collapseEl.addEventListener('show.bs.collapse', function () {
            btnToggle.innerHTML = '<span class="btn-text">Sembunyikan Berita</span><i class="ki-duotone ki-up fs-4 ms-2"><span class="path1"></span><span class="path2"></span></i>';
        });
        collapseEl.addEventListener('hide.bs.collapse', function () {
            btnToggle.innerHTML = '<span class="btn-text">Lihat Berita Lainnya</span><i class="ki-duotone ki-down fs-4 ms-2"><span class="path1"></span><span class="path2"></span></i>';
        });
    }
});
</script>
