<!--begin::Programs Section-->
<?php
$programsList = ! empty($workPrograms) ? $workPrograms : [];
$initialPrograms = ! empty($programsList) ? array_slice($programsList, 0, 6) : [];
$remainingPrograms = ! empty($programsList) && count($programsList) > 6 ? array_slice($programsList, 6) : [];

$statusMap = [
    'ongoing' => ['warning', 'Sedang Berjalan'],
    'planned' => ['primary', 'Direncanakan'],
    'done'    => ['success', 'Selesai'],
];

$divisionColors = [
    'PSDM'  => 'primary',
    'KAKA'  => 'info',
    'HUBLU' => 'success',
    'MIKAT' => 'warning',
    'EKRAF' => 'danger',
];
$programMonths = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
?>
<div class="py-10 py-lg-20 bg-light" id="programs">
    <div class="container">
        <!--begin::Heading-->
        <div class="text-center mb-12">
            <span class="badge badge-light-primary fs-7 fw-bold mb-3 px-4 py-2 text-uppercase">
                Program Kerja Unggulan
            </span>
            <h2 class="fs-2hx text-gray-900 mb-5" data-kt-scroll-offset="{default: 100, lg: 150}">
                Program Kerja HIMA SI
            </h2>
            <div class="fs-5 text-muted fw-semibold max-w-700px mx-auto">
                Rangkaian program kerja strategis dan inovatif dari setiap divisi untuk mengembangkan potensi, keahlian, dan kekeluargaan mahasiswa Sistem Informasi UMK.
            </div>
        </div>
        <!--end::Heading-->

        <?php if (! empty($initialPrograms)): ?>
            <!-- 6 Program Pertama -->
            <div class="row g-6 justify-content-center">
                <?php foreach ($initialPrograms as $programIndex => $proker): ?>
                    <?php
                    $divName = $proker['division_name'] ?: 'Umum';
                    $divColor = $divisionColors[$divName] ?? 'primary';
                    [$statusColor, $statusLabel] = $statusMap[$proker['status']] ?? ['secondary', ucfirst((string) $proker['status'])];
                    $modalTarget = '#modalProgram' . (int) $proker['id'];
                    $description = trim((string) ($proker['description'] ?? ''));
                    $descriptionExcerpt = mb_substr($description, 0, 180);
                    $targetDateLabel = '';
                    if (! empty($proker['target_date'])) {
                        $targetTimestamp = strtotime($proker['target_date']);
                        $targetDateLabel = date('j', $targetTimestamp) . ' ' . $programMonths[(int) date('n', $targetTimestamp)] . ' ' . date('Y', $targetTimestamp);
                    }
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <article class="card card-flush h-100 border border-gray-200 overflow-hidden shadow-sm hover-elevate-up d-flex flex-column justify-content-between">
                            <div class="program-card-header text-white p-6 d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <i class="ki-duotone ki-abstract-26 fs-2tx text-white me-3" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                    <div>
                                        <span class="fs-8 opacity-75 d-block">PROGRAM KERJA</span>
                                        <span class="fs-3 fw-boldest d-block text-white">Program <?= esc(str_pad((string) ($programIndex + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                                    </div>
                                </div>
                                <span class="badge badge-light-<?= esc($statusColor) ?> fs-8 fw-bold"><?= esc($statusLabel) ?></span>
                            </div>
                            <div class="card-body p-6">
                                <span class="badge badge-light-<?= esc($divColor) ?> fs-8 fw-bold px-3 py-2 mb-3">
                                    Divisi <?= esc($divName) ?>
                                </span>
                                <h3 class="fs-4 fw-bold text-gray-900 mb-3"><?= esc($proker['title']) ?></h3>
                                <p class="text-muted fs-6 mb-0">
                                    <?= esc($description !== '' ? $descriptionExcerpt : 'Informasi program kerja HIMA SI.') ?>
                                    <?= mb_strlen($description) > 180 ? '...' : '' ?>
                                </p>
                            </div>
                            <div class="px-6 pb-6 pt-0">
                                <?php if ($targetDateLabel !== ''): ?>
                                    <div class="d-flex align-items-center text-gray-600 fs-7">
                                        <i class="ki-duotone ki-calendar fs-5 text-primary me-2"><span class="path1"></span><span class="path2"></span></i>
                                        Target pelaksanaan: <?= esc($targetDateLabel) ?>
                                    </div>
                                <?php endif; ?>
                                <a href="<?= esc($modalTarget, 'attr') ?>" data-bs-toggle="modal" class="btn btn-sm btn-light-primary w-100 fw-semibold mt-4">
                                    Lihat informasi lengkap
                                    <i class="ki-duotone ki-information-2 fs-6 ms-1" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (! empty($remainingPrograms)): ?>
                <!-- Program Tambahan yang Terbuka ke Bawah Saat Diklik -->
                <div class="collapse" id="moreProgramsCollapse">
                    <div class="row g-6 mt-1 justify-content-center">
                        <?php foreach ($remainingPrograms as $programIndex => $proker): ?>
                            <?php
                            $divName = $proker['division_name'] ?: 'Umum';
                            $divColor = $divisionColors[$divName] ?? 'primary';
                            [$statusColor, $statusLabel] = $statusMap[$proker['status']] ?? ['secondary', ucfirst((string) $proker['status'])];
                            $modalTarget = '#modalProgram' . (int) $proker['id'];
                            $description = trim((string) ($proker['description'] ?? ''));
                            $descriptionExcerpt = mb_substr($description, 0, 180);
                            $targetDateLabel = '';
                            if (! empty($proker['target_date'])) {
                                $targetTimestamp = strtotime($proker['target_date']);
                                $targetDateLabel = date('j', $targetTimestamp) . ' ' . $programMonths[(int) date('n', $targetTimestamp)] . ' ' . date('Y', $targetTimestamp);
                            }
                            ?>
                            <div class="col-lg-4 col-md-6">
                                <article class="card card-flush h-100 border border-gray-200 overflow-hidden shadow-sm hover-elevate-up d-flex flex-column justify-content-between">
                                    <div class="program-card-header text-white p-6 d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <i class="ki-duotone ki-abstract-26 fs-2tx text-white me-3" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                            <div>
                                                <span class="fs-8 opacity-75 d-block">PROGRAM KERJA</span>
                                                <span class="fs-3 fw-boldest d-block text-white">Program <?= esc(str_pad((string) ($programIndex + 7), 2, '0', STR_PAD_LEFT)) ?></span>
                                            </div>
                                        </div>
                                        <span class="badge badge-light-<?= esc($statusColor) ?> fs-8 fw-bold"><?= esc($statusLabel) ?></span>
                                    </div>
                                    <div class="card-body p-6">
                                        <span class="badge badge-light-<?= esc($divColor) ?> fs-8 fw-bold px-3 py-2 mb-3">
                                            Divisi <?= esc($divName) ?>
                                        </span>
                                        <h3 class="fs-4 fw-bold text-gray-900 mb-3"><?= esc($proker['title']) ?></h3>
                                        <p class="text-muted fs-6 mb-0">
                                            <?= esc($description !== '' ? $descriptionExcerpt : 'Informasi program kerja HIMA SI.') ?>
                                            <?= mb_strlen($description) > 180 ? '...' : '' ?>
                                        </p>
                                    </div>
                                    <div class="px-6 pb-6 pt-0">
                                        <?php if ($targetDateLabel !== ''): ?>
                                            <div class="d-flex align-items-center text-gray-600 fs-7">
                                                <i class="ki-duotone ki-calendar fs-5 text-primary me-2"><span class="path1"></span><span class="path2"></span></i>
                                                Target pelaksanaan: <?= esc($targetDateLabel) ?>
                                            </div>
                                        <?php endif; ?>
                                        <a href="<?= esc($modalTarget, 'attr') ?>" data-bs-toggle="modal" class="btn btn-sm btn-light-primary w-100 fw-semibold mt-4">
                                            Lihat informasi lengkap
                                            <i class="ki-duotone ki-information-2 fs-6 ms-1" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                        </a>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Tombol Buka/Tutup Program Lainnya ke Bawah -->
                <div class="text-center mt-12">
                    <button type="button" class="btn btn-primary px-8 py-3" id="btnToggleMorePrograms" data-bs-toggle="collapse" data-bs-target="#moreProgramsCollapse" aria-expanded="false" aria-controls="moreProgramsCollapse">
                        <span class="btn-text">Lihat Program Lainnya</span>
                        <i class="ki-duotone ki-down fs-4 ms-2"><span class="path1"></span><span class="path2"></span></i>
                    </button>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <p class="text-center text-muted mb-0">Belum ada program kerja yang diterbitkan.</p>
        <?php endif; ?>
    </div>
</div>
<!--end::Programs Section-->

<!--begin::Program Details Modals-->
<?php foreach ($programsList as $proker): ?>
    <?php
    $programId = (int) $proker['id'];
    $divName = $proker['division_name'] ?: 'Umum';
    [$statusColor, $statusLabel] = $statusMap[$proker['status']] ?? ['secondary', ucfirst((string) $proker['status'])];
    $targetDateLabel = 'Belum ditentukan';
    if (! empty($proker['target_date'])) {
        $targetTimestamp = strtotime($proker['target_date']);
        $targetDateLabel = date('j', $targetTimestamp) . ' ' . $programMonths[(int) date('n', $targetTimestamp)] . ' ' . date('Y', $targetTimestamp);
    }
    $objective = trim((string) ($proker['objectives'] ?? ''));
    ?>
    <div class="modal fade" id="modalProgram<?= $programId ?>" tabindex="-1" aria-labelledby="modalProgramLabel<?= $programId ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header pb-4 border-0">
                    <div>
                        <span class="badge badge-light-primary fs-8 fw-semibold mb-2">Program Kerja HIMA SI</span>
                        <h3 class="modal-title fs-3 fw-bold text-gray-900" id="modalProgramLabel<?= $programId ?>">
                            <?= esc($proker['title']) ?>
                        </h3>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <span class="badge badge-light-primary"><?= esc($divName) ?></span>
                            <span class="badge badge-light-<?= esc($statusColor) ?>"><?= esc($statusLabel) ?></span>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary ms-2" data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="ki-duotone ki-cross fs-1" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                    </button>
                </div>
                <div class="modal-body py-4">
                    <div class="bg-light rounded p-4 mb-6">
                        <div class="text-muted fs-8 mb-1">Target pelaksanaan</div>
                        <div class="fw-semibold text-gray-900 fs-7"><?= esc($targetDateLabel) ?></div>
                    </div>

                    <section class="mb-6">
                        <h4 class="fs-6 fw-bold text-gray-900 mb-2">Deskripsi Program</h4>
                        <div class="text-gray-700 fs-6 lh-lg"><?= nl2br(esc($proker['description'] ?: 'Informasi deskripsi belum tersedia.')) ?></div>
                    </section>

                    <?php if ($objective !== ''): ?>
                        <section class="bg-light rounded p-5">
                            <h4 class="fs-6 fw-bold text-gray-900 mb-2">Tujuan Program</h4>
                            <div class="text-gray-700 fs-6 lh-lg"><?= nl2br(esc($objective)) ?></div>
                        </section>
                    <?php else: ?>
                        <div class="alert alert-info mb-0" role="status">
                            Informasi tujuan program ini belum dilengkapi.
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<!--end::Program Details Modals-->

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnTogglePrograms = document.getElementById('btnToggleMorePrograms');
    const collapseProgramsEl = document.getElementById('moreProgramsCollapse');
    if (btnTogglePrograms && collapseProgramsEl) {
        collapseProgramsEl.addEventListener('show.bs.collapse', function () {
            btnTogglePrograms.innerHTML = '<span class="btn-text">Sembunyikan Program</span><i class="ki-duotone ki-up fs-4 ms-2"><span class="path1"></span><span class="path2"></span></i>';
        });
        collapseProgramsEl.addEventListener('hide.bs.collapse', function () {
            btnTogglePrograms.innerHTML = '<span class="btn-text">Lihat Program Lainnya</span><i class="ki-duotone ki-down fs-4 ms-2"><span class="path1"></span><span class="path2"></span></i>';
        });
    }
});
</script>
