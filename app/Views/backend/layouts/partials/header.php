<?php
helper(['form', 'url']);
$profileName   = (string) (session('user_name') ?? 'Administrator');
$profileAvatar = session('user_avatar');
$profileRole   = session('role_name') ?: role_label(session('role_slug'));
?>
<header class="admin-topbar" id="kt_header">
    <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="btn btn-sm btn-light d-lg-none" id="adminSidebarToggle" aria-label="Buka menu">
                <i class="ki-duotone ki-abstract-14 fs-3"><span class="path1"></span><span class="path2"></span></i>
            </button>
            <a href="<?= site_url('admin') ?>" class="text-decoration-none">
                <span class="d-block text-muted fs-8 text-uppercase fw-bold">HIMA SI</span>
                <span class="text-gray-900 fw-bold fs-6">Panel Admin</span>
            </a>
        </div>
        <div class="d-flex align-items-center gap-2 gap-sm-3">
            <div class="dropdown">
                <button type="button" class="admin-profile-trigger btn btn-sm d-flex align-items-center gap-2" id="adminProfileMenu" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu profil <?= esc($profileName, 'attr') ?>">
                    <span class="d-none d-sm-block text-end">
                        <span class="d-block text-gray-900 fw-semibold fs-7"><?= esc($profileName) ?></span>
                        <span class="text-muted fs-8"><?= esc($profileRole) ?></span>
                    </span>
                    <span class="admin-profile-avatar d-flex align-items-center justify-content-center rounded-circle bg-light-primary text-primary">
                        <?php if (! empty($profileAvatar)): ?>
                            <img src="<?= esc(base_url($profileAvatar), 'attr') ?>" alt="">
                        <?php else: ?>
                            <span class="fw-bold"><?= esc(mb_substr($profileName, 0, 1)) ?></span>
                        <?php endif; ?>
                    </span>
                    <i class="ki-duotone ki-down fs-7" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end admin-profile-dropdown" aria-labelledby="adminProfileMenu">
                    <div class="admin-profile-dropdown-header">
                        <span class="admin-profile-avatar d-flex align-items-center justify-content-center rounded-circle bg-light-primary text-primary">
                            <?php if (! empty($profileAvatar)): ?>
                                <img src="<?= esc(base_url($profileAvatar), 'attr') ?>" alt="">
                            <?php else: ?>
                                <span class="fw-bold"><?= esc(mb_substr($profileName, 0, 1)) ?></span>
                            <?php endif; ?>
                        </span>
                        <span class="admin-profile-dropdown-identity">
                            <span class="d-block text-gray-900 fw-bold"><?= esc($profileName) ?></span>
                            <span class="d-block text-muted fs-8"><?= esc($profileRole) ?></span>
                        </span>
                    </div>
                    <div class="admin-profile-dropdown-actions">
                        <a class="admin-profile-dropdown-item" href="<?= site_url('admin/profil') ?>">
                            <span class="admin-profile-dropdown-icon">
                                <i class="ki-duotone ki-user fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                            </span>
                            <span>
                                <span class="d-block fw-semibold">Profil Saya</span>
                                <span class="d-block text-muted fs-8">Lihat dan ubah profil</span>
                            </span>
                        </a>
                        <form method="post" action="<?= site_url('logout') ?>" class="mb-0">
                            <?= csrf_field() ?>
                            <button class="admin-profile-dropdown-item admin-profile-dropdown-logout" type="submit">
                                <span class="admin-profile-dropdown-icon">
                                    <i class="ki-duotone ki-exit-right-corner fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                </span>
                                <span>
                                    <span class="d-block fw-semibold">Logout</span>
                                    <span class="d-block fs-8">Keluar dari akun</span>
                                </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
