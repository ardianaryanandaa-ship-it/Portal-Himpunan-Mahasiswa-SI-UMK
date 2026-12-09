<?php
$organization = config('Organization');
$currentUri   = trim(uri_string(), '/');
$isActive     = static fn (string $prefix): bool => $currentUri === $prefix || str_starts_with($currentUri, $prefix . '/');
?>
<aside class="admin-sidebar" id="adminSidebar">
    <a href="<?= site_url('admin') ?>" class="admin-brand">
        <img src="<?= esc($organization->logoUrl(), 'attr') ?>" alt="Logo <?= esc($organization->name, 'attr') ?>">
        <span>
            <strong class="d-block text-white fs-5"><?= esc($organization->name) ?></strong>
            <small class="text-gray-500 fs-8">Panel Pengurus</small>
        </span>
    </a>

    <nav class="admin-menu" aria-label="Menu admin">
        <?php if (has_permission('dashboard.view')): ?>
            <div class="admin-menu-label">Utama</div>
            <a class="admin-link <?= $currentUri === 'admin' ? 'active' : '' ?>" href="<?= site_url('admin') ?>">
                <i class="ki-duotone ki-element-11"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                Dashboard
            </a>
        <?php endif; ?>

        <?php if (has_permission('aspirasi.view') || has_permission('rekrutmen.view')): ?>
            <div class="admin-menu-label">Master Data</div>
        <?php endif; ?>
        <?php if (has_permission('struktur.view')): ?>
            <a class="admin-link <?= $currentUri === 'admin/divisi' ? 'active' : '' ?>" href="<?= site_url('admin/divisi') ?>">
                <i class="ki-duotone ki-tree"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                Struktur Organisasi
            </a>
            <a class="admin-link <?= $isActive('admin/divisi/anggota') ? 'active' : '' ?>" href="<?= site_url('admin/divisi/anggota') ?>">
                <i class="ki-duotone ki-people"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                Anggota Organisasi
            </a>
        <?php endif; ?>

        <?php if (has_permission('aspirasi.view') || has_permission('rekrutmen.view')): ?>
            <div class="admin-menu-label">Layanan</div>
        <?php endif; ?>
        <?php if (has_permission('aspirasi.view')): ?>
            <a class="admin-link <?= $isActive('admin/aspirasi') ? 'active' : '' ?>" href="<?= site_url('admin/aspirasi') ?>">
                <i class="ki-duotone ki-messages"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                Aspirasi
            </a>
        <?php endif; ?>
        <?php if (has_permission('rekrutmen.view')): ?>
            <a class="admin-link <?= $isActive('admin/rekrutmen') ? 'active' : '' ?>" href="<?= site_url('admin/rekrutmen') ?>">
                <i class="ki-duotone ki-people"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                Rekrutmen
            </a>
        <?php endif; ?>

        <?php if (has_permission('berita.view') || has_permission('galeri.view') || has_permission('faq.view') || has_role('super-admin')): ?>
            <div class="admin-menu-label">Konten</div>
        <?php endif; ?>
        <?php if (has_role('super-admin')): ?>
            <a class="admin-link <?= $isActive('admin/slider') ? 'active' : '' ?>" href="<?= site_url('admin/slider') ?>">
                <i class="ki-duotone ki-slider-horizontal"><span class="path1"></span><span class="path2"></span></i>
                Slider Beranda
            </a>
        <?php endif; ?>
        <?php if (has_permission('faq.view')): ?>
            <a class="admin-link <?= $isActive('admin/faq') ? 'active' : '' ?>" href="<?= site_url('admin/faq') ?>">
                <i class="ki-duotone ki-question-2"><span class="path1"></span><span class="path2"></span></i>
                FAQ
            </a>
        <?php endif; ?>
        <?php if (has_permission('berita.view')): ?>
            <a class="admin-link <?= $isActive('admin/berita') ? 'active' : '' ?>" href="<?= site_url('admin/berita') ?>">
                <i class="ki-duotone ki-notepad-edit"><span class="path1"></span><span class="path2"></span></i>
                Berita
            </a>
        <?php endif; ?>
        <?php if (has_permission('galeri.view')): ?>
            <a class="admin-link <?= $isActive('admin/galeri') ? 'active' : '' ?>" href="<?= site_url('admin/galeri') ?>">
                <i class="ki-duotone ki-picture"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                Galeri
            </a>
        <?php endif; ?>

        <?php if (has_permission('proker.view')): ?>
            <a class="admin-link <?= $isActive('admin/proker') ? 'active' : '' ?>" href="<?= site_url('admin/proker') ?>">
                <i class="ki-duotone ki-calendar-tick"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span><span class="path6"></span></i>
                Program Kerja
            </a>
        <?php endif; ?>

        <?php if (has_permission('event.view')): ?>
            <div class="admin-menu-label">Kegiatan</div>
            <a class="admin-link <?= $isActive('admin/event') ? 'active' : '' ?>" href="<?= site_url('admin/event') ?>">
                <i class="ki-duotone ki-calendar"><span class="path1"></span><span class="path2"></span></i>
                Event &amp; Peserta
            </a>
        <?php endif; ?>

        <?php if (has_role('super-admin')): ?>
            <div class="admin-menu-label">Sistem</div>
            <a class="admin-link <?= $isActive('admin/pengguna') ? 'active' : '' ?>" href="<?= site_url('admin/pengguna') ?>">
                <i class="ki-duotone ki-profile-user"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                Kelola Pengguna
            </a>
            <a class="admin-link <?= $isActive('admin/peran') ? 'active' : '' ?>" href="<?= site_url('admin/peran') ?>">
                <i class="ki-duotone ki-security-user"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                Role &amp; Permission
            </a>
        <?php endif; ?>

        <a class="admin-link" href="<?= site_url('/') ?>" target="_blank" rel="noopener">
            <i class="ki-duotone ki-exit-right-corner"><span class="path1"></span><span class="path2"></span></i>
            Lihat Website
        </a>
    </nav>
</aside>
<div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>
