<!--begin::Organization Section-->
<!-- Struktur pengurus disajikan sebagai daftar kartu ringkas agar mudah dibaca dan tetap profesional. -->
<?php
$bphMemberCount = $bphMemberCount ?? 0;
$departmentMembers = $departmentMembers ?? [];
$organizationDivisions = $organizationDivisions ?? [];
$bphDivisions = array_values(array_filter(
    $organizationDivisions,
    static fn (array $division): bool => ($division['division_type'] ?? 'department') === 'bph'
));
$departments = array_values(array_filter(
    $organizationDivisions,
    static fn (array $division): bool => ($division['division_type'] ?? 'department') !== 'bph'
));
$organizationCards = array_merge($bphDivisions, $departments);

?>
<div class="py-12 py-lg-20 organization-section" id="team">
    <div class="container">
        <div class="text-center mb-12">
            <span class="badge badge-light-primary fs-7 fw-bold mb-3 px-4 py-2 text-uppercase">
                Struktur Pengurus
            </span>
            <h2 class="fs-2hx text-gray-900 mb-5" data-kt-scroll-offset="{default: 100, lg: 150}">
                Pengurus HIMA SI UMK
            </h2>
            <div class="fs-5 text-muted fw-semibold max-w-700px mx-auto">
                Bersama menjalankan organisasi melalui kepemimpinan dan kolaborasi setiap departemen.
            </div>
        </div>

        <div class="organization-subheading mb-7">
            <div>
                <span class="organization-subheading-label"><?= count($bphDivisions) ?> BPH · <?= count($departments) ?> Departemen</span>
                <h3 class="fs-3 fw-bold text-gray-900 mb-1">Struktur Organisasi</h3>
            </div>
            <span class="text-muted fs-6">Kenali pengurus inti dan seluruh departemen HIMA SI.</span>
        </div>

        <div class="organization-poster-grid">
            <?php foreach ($organizationCards as $division): ?>
                <?php
                $isBph = ($division['division_type'] ?? 'department') === 'bph';
                $acronym = strtok(trim($division['name']), ' (');
                $divisionRoster = $isBph ? [] : array_values(array_filter(
                    $departmentMembers,
                    static fn (array $member): bool => (int) $member['division_id'] === (int) $division['id']
                ));
                $memberCount = $isBph ? $bphMemberCount : count($divisionRoster);
                $cardDescription = trim((string) ($division['description'] ?? ''));
                if ($cardDescription === '' && $isBph) {
                    $cardDescription = 'Mengenal susunan pengurus inti yang mengoordinasikan jalannya organisasi.';
                }
                $cardUrl = $isBph
                    ? site_url('struktur/bph')
                    : site_url('struktur/departemen/' . (int) $division['id']);
                ?>
                <a href="<?= $cardUrl ?>" class="organization-poster-card <?= $isBph ? 'organization-bph-poster-card' : 'organization-department-poster-card' ?>">
                    <span class="organization-poster-image">
                        <?php if (! empty($division['poster_image'])): ?>
                            <img src="<?= esc(base_url($division['poster_image']), 'attr') ?>" alt="Poster <?= esc($division['name'], 'attr') ?>" loading="lazy">
                        <?php else: ?>
                            <span class="organization-poster-placeholder" aria-hidden="true">
                                <i class="ki-duotone ki-people fs-2x"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                <strong><?= esc($acronym) ?></strong>
                            </span>
                        <?php endif; ?>
                    </span>
                    <span class="organization-poster-copy">
                        <span class="organization-subheading-label"><?= $isBph ? 'BPH HIMA SI UMK' : 'Departemen ' . esc($acronym) ?></span>
                        <strong><?= esc($division['name']) ?></strong>
                        <span class="organization-poster-description"><?= esc($cardDescription) ?></span>
                        <span class="organization-poster-meta">
                            <?= $memberCount ?> <?= $isBph ? 'pengurus aktif' : 'anggota aktif' ?>
                            <span aria-hidden="true">·</span>
                            Lihat seluruh anggota
                        </span>
                    </span>
                    <span class="organization-poster-arrow" aria-hidden="true">
                        <i class="ki-duotone ki-arrow-right fs-2"><span class="path1"></span><span class="path2"></span></i>
                    </span>
                </a>
            <?php endforeach; ?>
            <?php if ($organizationCards === []): ?>
                <div class="organization-empty-state">
                    <p class="text-muted mb-0">Informasi departemen sedang diperbarui.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!--end::Organization Section-->
