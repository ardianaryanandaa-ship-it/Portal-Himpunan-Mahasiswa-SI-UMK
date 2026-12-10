<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// Halaman publik
$routes->get('/', 'Frontend\LandingController::index', ['as' => 'home', 'filter' => 'honeypot']);
$routes->get('landing', 'Frontend\LandingController::index', ['as' => 'landing', 'filter' => 'honeypot']);

// Autentikasi panel
$routes->get('login', 'Backend\AuthController::showLoginForm');
$routes->post('login', 'Backend\AuthController::attemptLogin');
$routes->post('logout', 'Backend\AuthController::logout', ['filter' => 'auth']);
$routes->get('lupa-sandi', 'Backend\AuthController::showForgotPassword');
$routes->get('daftar-akun', 'Backend\AuthController::showRegistration');
$routes->post('daftar-akun', 'Backend\AuthController::register');

// Form aspirasi publik (honeypot + throttler di controller)
$routes->post('aspirasi', 'Backend\AspirasiController::store', ['filter' => 'honeypot']);
$routes->post('faq/tanya', 'Backend\FaqController::submitQuestion', ['filter' => 'honeypot']);
$routes->get('rekrutmen', 'Frontend\RecruitmentController::index');
$routes->post('rekrutmen/cek-status', 'Frontend\RecruitmentController::checkStatus');
$routes->get('rekrutmen/(:segment)', 'Frontend\RecruitmentController::show/$1');
$routes->post('rekrutmen/(:segment)', 'Frontend\RecruitmentController::submit/$1', ['filter' => 'honeypot']);
$routes->get('galeri', 'Frontend\GalleryController::index');
$routes->get('struktur/departemen/(:num)', 'Frontend\OrganizationController::division/$1');
$routes->get('proker/(:num)', 'Frontend\WorkProgramController::show/$1');
$routes->get('berita/(:segment)', 'Frontend\NewsController::show/$1');

// Panel admin
$routes->group('admin', ['filter' => 'auth', 'namespace' => 'App\Controllers\Backend'], static function ($routes) {
    $routes->get('/', 'DashboardController::index', ['filter' => 'permission:dashboard.view']);
    $routes->get('profil', 'ProfileController::index');
    $routes->post('profil', 'ProfileController::update');
    $routes->get('profil/password', 'ProfileController::changePassword');
    $routes->post('profil/password', 'ProfileController::updatePassword');

    $routes->group('pengguna', ['filter' => 'role:super-admin'], static function ($routes) {
        $routes->get('/', 'UserController::index');
        $routes->get('tambah', 'UserController::create');
        $routes->post('tambah', 'UserController::store');
        $routes->get('(:num)/edit', 'UserController::edit/$1');
        $routes->post('(:num)/edit', 'UserController::update/$1');
        $routes->post('(:num)/toggle', 'UserController::toggleActive/$1');
        $routes->post('(:num)/hapus', 'UserController::delete/$1');
        $routes->post('hapus-pilihan', 'SelectionController::users');
        $routes->post('(:num)/reset-password', 'UserController::resetPassword/$1');
    });

    $routes->group('peran', ['filter' => 'role:super-admin'], static function ($routes) {
        $routes->get('/', 'RolePermissionController::index');
        $routes->post('/', 'RolePermissionController::update');
    });

    $routes->group('aspirasi', ['filter' => 'permission:aspirasi.view'], static function ($routes) {
        $routes->get('/', 'AspirasiController::index');
        $routes->get('(:num)', 'AspirasiController::show/$1');
        $routes->get('ekspor', 'AspirasiController::export');
        $routes->post('(:num)/status', 'AspirasiController::updateStatus/$1', ['filter' => 'permission:aspirasi.manage']);
        $routes->post('(:num)/publish', 'AspirasiController::togglePublish/$1', ['filter' => 'permission:aspirasi.manage']);
        $routes->post('(:num)/delete', 'AspirasiController::delete/$1', ['filter' => 'permission:aspirasi.manage']);
        $routes->post('hapus-pilihan', 'SelectionController::aspirations', ['filter' => 'permission:aspirasi.manage']);
    });

    $routes->group('faq', ['filter' => 'permission:faq.view'], static function ($routes) {
        $routes->get('/', 'FaqController::index');
        $routes->get('tambah', 'FaqController::create', ['filter' => 'permission:faq.manage']);
        $routes->post('tambah', 'FaqController::store', ['filter' => 'permission:faq.manage']);
        $routes->get('(:num)/edit', 'FaqController::edit/$1', ['filter' => 'permission:faq.manage']);
        $routes->post('(:num)/edit', 'FaqController::update/$1', ['filter' => 'permission:faq.manage']);
        $routes->post('(:num)/hapus', 'FaqController::delete/$1', ['filter' => 'permission:faq.manage']);
        $routes->post('hapus-pilihan', 'SelectionController::faqs', ['filter' => 'permission:faq.manage']);
    });

    $routes->group('berita', ['filter' => 'permission:berita.view'], static function ($routes) {
        $routes->get('/', 'NewsController::index');
        $routes->get('tambah', 'NewsController::create', ['filter' => 'permission:berita.manage']);
        $routes->post('tambah', 'NewsController::store', ['filter' => 'permission:berita.manage']);
        $routes->get('(:num)/edit', 'NewsController::edit/$1', ['filter' => 'permission:berita.manage']);
        $routes->post('(:num)/edit', 'NewsController::update/$1', ['filter' => 'permission:berita.manage']);
        $routes->post('(:num)/hapus', 'NewsController::delete/$1', ['filter' => 'permission:berita.manage']);
        $routes->post('hapus-pilihan', 'SelectionController::news', ['filter' => 'permission:berita.manage']);
    });

    $routes->group('galeri', ['filter' => 'permission:galeri.view'], static function ($routes) {
        $routes->get('/', 'GalleryController::index');
        $routes->get('tambah', 'GalleryController::create', ['filter' => 'permission:galeri.manage']);
        $routes->post('tambah', 'GalleryController::store', ['filter' => 'permission:galeri.manage']);
        $routes->get('(:num)/edit', 'GalleryController::edit/$1', ['filter' => 'permission:galeri.manage']);
        $routes->post('(:num)/edit', 'GalleryController::update/$1', ['filter' => 'permission:galeri.manage']);
        $routes->post('(:num)/toggle', 'GalleryController::toggleActive/$1', ['filter' => 'permission:galeri.manage']);
        $routes->post('(:num)/hapus', 'GalleryController::delete/$1', ['filter' => 'permission:galeri.manage']);
    });

    $routes->group('slider', ['filter' => 'role:super-admin'], static function ($routes) {
        $routes->get('/', 'HeroSlideController::index');
        $routes->post('gambar', 'HeroSlideController::saveImage');
        $routes->post('teks/tambah', 'HeroSlideController::addText');
        $routes->post('teks/(:num)/edit', 'HeroSlideController::updateText/$1');
        $routes->post('teks/(:num)/toggle', 'HeroSlideController::toggleText/$1');
        $routes->post('teks/(:num)/hapus', 'HeroSlideController::deleteText/$1');
    });

    $routes->group('divisi', ['filter' => 'permission:struktur.view'], static function ($routes) {
        $routes->get('/', 'DivisionController::index');
        $routes->get('tambah', 'DivisionController::create', ['filter' => 'permission:struktur.manage']);
        $routes->post('tambah', 'DivisionController::store', ['filter' => 'permission:struktur.manage']);
        $routes->get('(:num)/edit', 'DivisionController::edit/$1', ['filter' => 'permission:struktur.manage']);
        $routes->post('(:num)/edit', 'DivisionController::update/$1', ['filter' => 'permission:struktur.manage']);
        $routes->post('(:num)/hapus', 'DivisionController::delete/$1', ['filter' => 'permission:struktur.manage']);
        $routes->post('hapus-pilihan', 'SelectionController::divisions', ['filter' => 'permission:struktur.manage']);

        $routes->get('anggota', 'MemberController::index');
        $routes->get('anggota/tambah', 'MemberController::create', ['filter' => 'permission:struktur.manage']);
        $routes->post('anggota/tambah', 'MemberController::store', ['filter' => 'permission:struktur.manage']);
        $routes->get('anggota/(:num)/edit', 'MemberController::edit/$1', ['filter' => 'permission:struktur.manage']);
        $routes->post('anggota/(:num)/edit', 'MemberController::update/$1', ['filter' => 'permission:struktur.manage']);
        $routes->post('anggota/(:num)/toggle', 'MemberController::toggleActive/$1', ['filter' => 'permission:struktur.manage']);
        $routes->post('anggota/(:num)/hapus', 'MemberController::delete/$1', ['filter' => 'permission:struktur.manage']);
        $routes->post('anggota/hapus-pilihan', 'SelectionController::members', ['filter' => 'permission:struktur.manage']);
    });

    $routes->group('proker', ['filter' => 'permission:proker.view'], static function ($routes) {
        $routes->get('/', 'WorkProgramController::index');
        $routes->get('tambah', 'WorkProgramController::create', ['filter' => 'permission:proker.manage']);
        $routes->post('tambah', 'WorkProgramController::store', ['filter' => 'permission:proker.manage']);
        $routes->get('(:num)/edit', 'WorkProgramController::edit/$1', ['filter' => 'permission:proker.manage']);
        $routes->post('(:num)/edit', 'WorkProgramController::update/$1', ['filter' => 'permission:proker.manage']);
        $routes->post('(:num)/hapus', 'WorkProgramController::delete/$1', ['filter' => 'permission:proker.manage']);
        $routes->post('hapus-pilihan', 'SelectionController::workPrograms', ['filter' => 'permission:proker.manage']);
    });

    $routes->get('event', 'EventController::index', ['filter' => 'permission:event.view']);
    $routes->get('event/tambah', 'EventController::create', ['filter' => 'permission:event.manage']);
    $routes->post('event/tambah', 'EventController::store', ['filter' => 'permission:event.manage']);
    $routes->get('event/(:num)/edit', 'EventController::edit/$1', ['filter' => 'permission:event.manage']);
    $routes->post('event/(:num)/edit', 'EventController::update/$1', ['filter' => 'permission:event.manage']);
    $routes->post('event/(:num)/hapus', 'EventController::delete/$1', ['filter' => 'permission:event.manage']);
    $routes->post('event/hapus-pilihan', 'SelectionController::events', ['filter' => 'permission:event.manage']);

    $routes->group('rekrutmen', ['filter' => 'permission:rekrutmen.view'], static function ($routes) {
        $routes->get('/', 'RecruitmentController::index');
        $routes->get('(:num)/pelamar', 'RecruitmentController::applications/$1');
        $routes->get('(:num)/pelamar/cetak', 'RecruitmentController::printApplications/$1', ['filter' => 'permission:rekrutmen.applications.print']);
        $routes->get('(:num)/pelamar/(:num)', 'RecruitmentController::application/$1/$2');
        $routes->get('(:num)/pelamar/(:num)/cv', 'RecruitmentController::downloadCv/$1/$2');
        $routes->get('(:num)/pelamar/(:num)/ktm', 'RecruitmentController::downloadKtm/$1/$2');
        $routes->post('(:num)/pelamar/(:num)/status', 'RecruitmentController::updateApplicationStatus/$1/$2', ['filter' => 'permission:rekrutmen.manage']);
        $routes->post('(:num)/pelamar/(:num)/hapus', 'RecruitmentController::deleteApplication/$1/$2', ['filter' => 'permission:rekrutmen.applications.delete']);
        $routes->get('tambah', 'RecruitmentController::create', ['filter' => 'permission:rekrutmen.manage']);
        $routes->post('tambah', 'RecruitmentController::store', ['filter' => 'permission:rekrutmen.manage']);
        $routes->get('(:num)/edit', 'RecruitmentController::edit/$1', ['filter' => 'permission:rekrutmen.manage']);
        $routes->post('(:num)/edit', 'RecruitmentController::update/$1', ['filter' => 'permission:rekrutmen.manage']);
        $routes->post('(:num)/hapus', 'RecruitmentController::delete/$1', ['filter' => 'permission:rekrutmen.manage']);
        $routes->post('hapus-pilihan', 'SelectionController::recruitmentPeriods', ['filter' => 'permission:rekrutmen.manage']);
    });
});
