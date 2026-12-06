<?= $this->extend('backend/layouts/auth_metronic') ?>

<?= $this->section('content') ?>
    <div class="auth-register-intro">
        <div class="auth-register-eyebrow">PENDAFTARAN PENGGUNA</div>
        <h1 class="auth-login-heading">Buat akun baru</h1>
        <div class="auth-login-description">Lengkapi data di bawah untuk mulai menggunakan portal HIMA SI.</div>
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

    <form method="post" action="<?= site_url('daftar-akun') ?>" class="auth-login-form auth-register-form">
        <?= csrf_field() ?>
        <div class="row g-4 mb-4">
            <div class="col-sm-6">
                <div class="fv-row">
                    <label for="full_name" class="form-label fs-6 fw-bold text-gray-900">Nama lengkap</label>
                    <input id="full_name" name="full_name" type="text" class="form-control form-control-lg form-control-solid"
                           value="<?= esc(old('full_name')) ?>" required maxlength="150" autocomplete="name" autofocus>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="fv-row">
                    <label for="username" class="form-label fs-6 fw-bold text-gray-900">Username</label>
                    <input id="username" name="username" type="text" class="form-control form-control-lg form-control-solid"
                           value="<?= esc(old('username')) ?>" required minlength="3" maxlength="100" autocomplete="username" autocapitalize="none">
                </div>
            </div>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-sm-6">
                <div class="fv-row">
                    <label for="email" class="form-label fs-6 fw-bold text-gray-900">Email</label>
                    <input id="email" name="email" type="email" class="form-control form-control-lg form-control-solid"
                           value="<?= esc(old('email')) ?>" required maxlength="150" autocomplete="email">
                </div>
            </div>
            <div class="col-sm-6">
                <div class="fv-row">
                    <label for="whatsapp_number" class="form-label fs-6 fw-bold text-gray-900">Nomor WhatsApp</label>
                    <input id="whatsapp_number" name="whatsapp_number" type="tel" inputmode="tel"
                           class="form-control form-control-lg form-control-solid"
                           value="<?= esc(old('whatsapp_number')) ?>" required maxlength="20"
                           placeholder="08xxxxxxxxxx" autocomplete="tel">
                </div>
            </div>
        </div>
        <div class="row g-4 mb-8">
            <div class="col-md-6">
                <label for="password" class="form-label fs-6 fw-bold text-gray-900">Kata sandi</label>
                <div class="auth-password-field">
                    <input id="password" name="password" type="password" class="form-control form-control-lg form-control-solid"
                           required minlength="8" maxlength="255" autocomplete="new-password" aria-describedby="password-help">
                    <button type="button" class="auth-password-toggle" data-password-toggle="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <i class="ki-duotone ki-eye fs-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                    </button>
                </div>
                <div id="password-help" class="form-text">Minimal 8 karakter.</div>
            </div>
            <div class="col-md-6">
                <label for="password_confirm" class="form-label fs-6 fw-bold text-gray-900">Konfirmasi</label>
                <div class="auth-password-field">
                    <input id="password_confirm" name="password_confirm" type="password" class="form-control form-control-lg form-control-solid"
                           required minlength="8" maxlength="255" autocomplete="new-password">
                    <button type="button" class="auth-password-toggle" data-password-toggle="password_confirm" aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false">
                        <i class="ki-duotone ki-eye fs-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                    </button>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-lg btn-primary w-100 auth-login-submit auth-register-submit">Buat akun</button>
    </form>

    <div class="auth-register-prompt text-center mt-6">
        Sudah punya akun?
        <a href="<?= site_url('login') ?>" class="auth-login-link">Masuk</a>
    </div>
<?= $this->endSection() ?>
