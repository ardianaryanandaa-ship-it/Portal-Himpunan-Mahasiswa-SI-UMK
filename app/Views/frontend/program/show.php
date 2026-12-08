<?= $this->extend('frontend/layouts/main') ?>

<?php
$monthNames = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$targetDate = null;
if (! empty($program['target_date'])) {
    $targetTimestamp = strtotime($program['target_date']);
    $targetDate = date('j', $targetTimestamp) . ' ' . $monthNames[(int) date('n', $targetTimestamp)] . ' ' . date('Y', $targetTimestamp);
}
$objective = trim((string) ($program['objectives'] ?? ''));
?>

<?= $this->section('content') ?>
<main class="py-10 py-lg-20">
    <div class="container">
        <a href="<?= site_url('/#programs') ?>" class="text-primary fw-semibold mb-6 d-inline-block">&larr; Kembali ke Program Kerja</a>

        <article class="card card-flush border border-gray-200 overflow-hidden shadow-sm">
            <header class="program-card-header text-white p-6 p-lg-8">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-4">
                    <div>
                        <span class="fs-7 opacity-75 d-block mb-2">PROGRAM KERJA HIMA SI</span>
                        <h1 class="fs-2x fw-bold text-white mb-3"><?= esc($program['title']) ?></h1>
                        <span class="badge badge-light-primary"><?= esc($program['division_name'] ?: 'Umum') ?></span>
                    </div>
                    <span class="badge badge-light-primary fs-7"><?= esc($statusLabels[$program['status']] ?? ucfirst($program['status'])) ?></span>
                </div>
            </header>

            <div class="card-body p-6 p-lg-10">
                <div class="row g-4 mb-8">
                    <div class="col-md-6">
                        <div class="bg-light rounded p-5 h-100">
                            <div class="text-muted fs-7 mb-1">Divisi pelaksana</div>
                            <div class="fw-bold text-gray-900"><?= esc($program['division_name'] ?: 'Umum') ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-light rounded p-5 h-100">
                            <div class="text-muted fs-7 mb-1">Status program</div>
                            <div class="fw-bold text-gray-900"><?= esc($statusLabels[$program['status']] ?? ucfirst($program['status'])) ?></div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="bg-light rounded p-5">
                            <div class="text-muted fs-7 mb-1">Target pelaksanaan</div>
                            <div class="fw-bold text-gray-900"><?= esc($targetDate ?? 'Belum ditentukan') ?></div>
                        </div>
                    </div>
                </div>

                <section class="mb-8">
                    <h2 class="fs-3 fw-bold text-gray-900 mb-3">Deskripsi Program</h2>
                    <div class="text-gray-700 fs-6 lh-lg"><?= nl2br(esc($program['description'] ?: 'Informasi deskripsi belum tersedia.')) ?></div>
                </section>

                <?php if ($objective !== ''): ?>
                    <section class="bg-light rounded p-6">
                        <h2 class="fs-4 fw-bold text-gray-900 mb-3">Tujuan Program</h2>
                        <div class="text-gray-700 lh-lg"><?= nl2br(esc($objective)) ?></div>
                    </section>
                <?php else: ?>
                    <div class="alert alert-info mb-0" role="status">
                        Informasi tujuan program ini belum dilengkapi.
                    </div>
                <?php endif; ?>
            </div>
        </article>
    </div>
</main>
<?= $this->endSection() ?>
