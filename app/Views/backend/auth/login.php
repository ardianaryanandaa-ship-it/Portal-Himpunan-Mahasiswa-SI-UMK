<?= $this->extend('backend/layouts/auth_metronic') ?>

<?= $this->section('content') ?>
    <div class="text-start mb-10">
        <h1 class="auth-login-heading">Masuk ke Panel</h1>
        <div class="auth-login-description">Gunakan username atau email dan kata sandi akun pengurus.</div>
    </div>

    <?php if ($message = session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" role="alert"><?= esc($message) ?></div>
    <?php endif; ?>

    <?php if ($validationErrors = session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger" role="alert">
            <?php foreach ($validationErrors as $validationError): ?>
                <div><?= esc($validationError) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($message = session()->getFlashdata('message')): ?>
        <div class="alert alert-success" role="status"><?= esc($message) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('login') ?>" class="auth-login-form">
        <?= csrf_field() ?>

        <div class="fv-row mb-8">
            <label for="identifier" class="form-label fs-6 fw-bold text-gray-900">Username atau email</label>
            <input id="identifier" name="identifier" type="text" class="form-control form-control-lg form-control-solid"
                   value="<?= esc($identifier ?? '') ?>" required maxlength="150" autocomplete="username" autocapitalize="none" autofocus>
        </div>

        <div class="fv-row mb-8">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <label for="password" class="form-label fs-6 fw-bold text-gray-900 mb-0">Kata sandi</label>
                <a href="<?= site_url('lupa-sandi') ?>" class="auth-login-link">Lupa sandi?</a>
            </div>
            <div class="auth-password-field">
                <input id="password" name="password" type="password" class="form-control form-control-lg form-control-solid"
                       required maxlength="255" autocomplete="current-password">
                <button type="button" class="auth-password-toggle" data-password-toggle="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                    <i class="ki-duotone ki-eye fs-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-lg btn-primary w-100 auth-login-submit">Masuk</button>
    </form>

    <div class="auth-register-prompt text-center mt-7">
        Belum punya akun?
        <a href="<?= site_url('daftar-akun') ?>" class="auth-login-link">Daftar akun</a>
    </div>

    <div class="text-center mt-6">
        <a href="<?= site_url('/') ?>" class="auth-login-back fs-7">&larr; Kembali ke halaman utama</a>
    </div>
<?= $this->endSection() ?>
