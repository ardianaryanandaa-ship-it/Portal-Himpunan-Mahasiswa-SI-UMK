<?php
$organization = config('Organization');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title><?= esc($title ?? 'Masuk - ' . $organization->name) ?></title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Halaman masuk panel backend HIMA SI Universitas Muria Kudus" />
    <link rel="shortcut icon" href="<?= base_url('gambar/images.png') ?>" />

    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="<?= base_url('assets/plugins/global/plugins.bundle.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/style.bundle.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/backend-auth.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/page-loader.css?v=20261213-06') ?>" rel="stylesheet" type="text/css" />
    
    <script>
        if (window.top != window.self) {
            window.top.location.replace(window.self.location.href);
        }
    </script>
</head>

<body id="kt_body" class="auth-page">
    <?= $this->include('frontend/partials/page_loader') ?>
    <div class="auth-shell d-flex flex-column flex-lg-row">
        <main class="auth-form-panel" aria-label="Formulir autentikasi">
            <div class="auth-form-content <?= esc($authLayoutClass ?? '', 'attr') ?>">
                <a href="<?= site_url('/') ?>" class="auth-form-brand">
                    <span class="auth-form-brand-logo">
                        <img src="<?= esc($organization->logoUrl(), 'attr') ?>" alt="Logo <?= esc($organization->name, 'attr') ?>">
                    </span>
                    <span class="auth-form-brand-copy">
                        <strong><?= esc($organization->name) ?></strong>
                        <small>Panel Pengurus <?= esc($organization->period) ?></small>
                    </span>
                </a>

                <div class="auth-form-body">
                    <?= $this->renderSection('content') ?>
                </div>

                <div class="auth-form-footer">Himpunan Mahasiswa Sistem Informasi · <?= esc($organization->university) ?></div>
            </div>
        </main>

        <aside class="auth-brand-panel d-none d-lg-flex" aria-label="Identitas organisasi">
            <div class="auth-brand-orb auth-brand-orb-top"></div>
            <div class="auth-brand-orb auth-brand-orb-bottom"></div>
            <div class="auth-brand-content">
                <div class="auth-brand-emblem">
                    <img src="<?= esc($organization->logoUrl(), 'attr') ?>" alt="">
                </div>
                <div class="auth-brand-kicker">Portal Pengurus · <?= esc($organization->period) ?></div>
                <h2><?= esc($organization->fullName) ?></h2>
                <p><?= esc($organization->tagline) ?></p>
                <div class="auth-brand-university"><?= esc($organization->university) ?></div>
            </div>
        </aside>
    </div>

    <!--begin::Global Javascript Bundle-->
    <script src="<?= base_url('assets/plugins/global/plugins.bundle.js') ?>"></script>
    <script src="<?= base_url('assets/js/scripts.bundle.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if ($popupSuccess = session()->getFlashdata('popup_success')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Kode Terkirim',
                    text: <?= json_encode((string) $popupSuccess) ?>,
                    confirmButtonText: 'Masukkan Kode',
                    confirmButtonColor: '#087f9d'
                });
            });
        </script>
    <?php endif; ?>
    <?php if ($popupError = session()->getFlashdata('popup_error')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Pengiriman Gagal',
                    text: <?= json_encode((string) $popupError) ?>,
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: '#dc3545'
                });
            });
        </script>
    <?php endif; ?>
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach(function (toggle) {
            toggle.addEventListener('click', function () {
                var input = document.getElementById(toggle.dataset.passwordToggle);
                if (!input) {
                    return;
                }

                var isVisible = input.type === 'text';
                input.type = isVisible ? 'password' : 'text';
                toggle.setAttribute('aria-pressed', isVisible ? 'false' : 'true');
                toggle.setAttribute('aria-label', isVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
                toggle.classList.toggle('is-active', !isVisible);
                input.focus();
            });
        });
    </script>
    <?= $this->renderSection('js') ?>
    <script src="<?= base_url('assets/js/custom/page-loader.js?v=20261213-01') ?>"></script>
</body>
</html>