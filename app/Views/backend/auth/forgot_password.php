<?= $this->extend('backend/layouts/auth_metronic') ?>

<?= $this->section('content') ?>
    <?php
    $whatsappUrl = $organization->whatsappUrl() . '?text=' . rawurlencode(
        'Halo Admin HIMA SI, saya lupa kata sandi akun portal. Saya siap memverifikasi kepemilikan akun untuk meminta reset kata sandi.'
    );
    $emailUrl = 'mailto:' . $organization->email
        . '?subject=' . rawurlencode('Permintaan Reset Kata Sandi Portal HIMA SI')
        . '&body=' . rawurlencode('Halo Admin HIMA SI, saya lupa kata sandi akun portal. Saya siap memverifikasi kepemilikan akun untuk meminta reset kata sandi.');
    ?>

    <div class="text-start mb-10">
        <h1 class="auth-login-heading">Bantuan kata sandi</h1>
        <div class="auth-login-description">
            Kata sandi yang sudah tersimpan tidak dapat ditampilkan. Hubungi admin untuk memverifikasi akun dan meminta reset kata sandi.
        </div>
    </div>

    <div class="d-grid gap-3">
        <a href="<?= esc($whatsappUrl, 'attr') ?>" class="btn btn-lg btn-primary auth-login-submit" target="_blank" rel="noopener">
            Hubungi Admin via WhatsApp
        </a>
        <!-- <a href="<?= esc($emailUrl, 'attr') ?>" class="btn btn-lg btn-light-primary">
            Hubungi Admin via Email
        </a> -->
    </div>

    <div class="text-center mt-8">
        <a href="<?= site_url('login') ?>" class="auth-login-back fs-7">&larr; Kembali ke halaman masuk</a>
    </div>
<?= $this->endSection() ?>
