<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// Halaman publik
$routes->get('/', 'Home::index', ['as' => 'home', 'filter' => 'honeypot']);
$routes->get('landing', 'Home::index', ['as' => 'landing', 'filter' => 'honeypot']);
$routes->get('tentang', 'Frontend\PageController::about');
$routes->get('kontak', 'Frontend\PageController::contact');
$routes->get('berita', 'Frontend\NewsController::index');
$routes->get('berita/(:segment)', 'Frontend\NewsController::show/$1');
$routes->get('galeri', 'Frontend\GalleryController::index');
$routes->get('struktur', 'Frontend\StructureController::index');
$routes->get('proker', 'Frontend\ProgramController::index');

// Agenda kegiatan publik
$routes->get('agenda', 'Frontend\AgendaController::index');
$routes->get('agenda/(:segment)', 'Frontend\AgendaController::show/$1', ['filter' => 'honeypot']);
$routes->post('agenda/(:segment)/daftar', 'Frontend\AgendaController::register/$1', ['filter' => 'honeypot']);

// Rekrutmen anggota publik
$routes->get('rekrutmen', 'Frontend\RecruitmentController::index');
$routes->get('rekrutmen/(:segment)', 'Frontend\RecruitmentController::show/$1', ['filter' => 'honeypot']);
$routes->post('rekrutmen/(:segment)/daftar', 'Frontend\RecruitmentController::apply/$1', ['filter' => 'honeypot']);

// Autentikasi panel
$routes->get('login', 'Backend\AuthController::showLoginForm');
$routes->post('login', 'Backend\AuthController::attemptLogin');
$routes->post('logout', 'Backend\AuthController::logout', ['filter' => 'auth']);

// Form aspirasi publik (honeypot + throttler di controller)
$routes->post('aspirasi', 'Backend\AspirasiController::store', ['filter' => 'honeypot']);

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
    });

    $routes->group('berita', ['filter' => 'permission:berita.view'], static function ($routes) {
        $routes->get('/', 'NewsController::index');
        $routes->get('tambah', 'NewsController::create', ['filter' => 'permission:berita.manage']);
        $routes->post('tambah', 'NewsController::store', ['filter' => 'permission:berita.manage']);
        $routes->get('(:num)/edit', 'NewsController::edit/$1', ['filter' => 'permission:berita.manage']);
        $routes->post('(:num)/edit', 'NewsController::update/$1', ['filter' => 'permission:berita.manage']);
        $routes->post('(:num)/hapus', 'NewsController::delete/$1', ['filter' => 'permission:berita.manage']);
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

    $routes->group('divisi', ['filter' => 'permission:struktur.view'], static function ($routes) {
        $routes->get('/', 'DivisionController::index');
        $routes->get('tambah', 'DivisionController::create', ['filter' => 'permission:struktur.manage']);
        $routes->post('tambah', 'DivisionController::store', ['filter' => 'permission:struktur.manage']);
        $routes->get('(:num)/edit', 'DivisionController::edit/$1', ['filter' => 'permission:struktur.manage']);
        $routes->post('(:num)/edit', 'DivisionController::update/$1', ['filter' => 'permission:struktur.manage']);
        $routes->post('(:num)/hapus', 'DivisionController::delete/$1', ['filter' => 'permission:struktur.manage']);

        $routes->get('anggota', 'MemberController::index');
        $routes->get('anggota/tambah', 'MemberController::create', ['filter' => 'permission:struktur.manage']);
        $routes->post('anggota/tambah', 'MemberController::store', ['filter' => 'permission:struktur.manage']);
        $routes->get('anggota/(:num)/edit', 'MemberController::edit/$1', ['filter' => 'permission:struktur.manage']);
        $routes->post('anggota/(:num)/edit', 'MemberController::update/$1', ['filter' => 'permission:struktur.manage']);
        $routes->post('anggota/(:num)/toggle', 'MemberController::toggleActive/$1', ['filter' => 'permission:struktur.manage']);
        $routes->post('anggota/(:num)/hapus', 'MemberController::delete/$1', ['filter' => 'permission:struktur.manage']);
    });

    $routes->group('proker', ['filter' => 'permission:proker.view'], static function ($routes) {
        $routes->get('/', 'WorkProgramController::index');
        $routes->get('tambah', 'WorkProgramController::create', ['filter' => 'permission:proker.manage']);
        $routes->post('tambah', 'WorkProgramController::store', ['filter' => 'permission:proker.manage']);
        $routes->get('(:num)/edit', 'WorkProgramController::edit/$1', ['filter' => 'permission:proker.manage']);
        $routes->post('(:num)/edit', 'WorkProgramController::update/$1', ['filter' => 'permission:proker.manage']);
        $routes->post('(:num)/hapus', 'WorkProgramController::delete/$1', ['filter' => 'permission:proker.manage']);
    });

    $routes->get('event', 'EventController::index', ['filter' => 'permission:event.view']);
    $routes->get('event/tambah', 'EventController::create', ['filter' => 'permission:event.manage']);
    $routes->post('event/tambah', 'EventController::store', ['filter' => 'permission:event.manage']);
    $routes->get('event/(:num)/edit', 'EventController::edit/$1', ['filter' => 'permission:event.manage']);
    $routes->post('event/(:num)/edit', 'EventController::update/$1', ['filter' => 'permission:event.manage']);
    $routes->post('event/(:num)/hapus', 'EventController::delete/$1', ['filter' => 'permission:event.manage']);

    $routes->get('event/(:num)/peserta', 'EventController::participants/$1', ['filter' => 'permission:event.view']);
    $routes->get('event/(:num)/peserta/ekspor', 'EventController::exportParticipants/$1', ['filter' => 'permission:event.view']);
    $routes->post('event/(:num)/peserta/(:num)/hapus', 'EventController::deleteParticipant/$1/$2', ['filter' => 'permission:event.manage']);

    $routes->group('rekrutmen', ['filter' => 'permission:rekrutmen.view'], static function ($routes) {
        $routes->get('/', 'RecruitmentController::index');
        $routes->get('tambah', 'RecruitmentController::create', ['filter' => 'permission:rekrutmen.manage']);
        $routes->post('tambah', 'RecruitmentController::store', ['filter' => 'permission:rekrutmen.manage']);
        $routes->get('(:num)/edit', 'RecruitmentController::edit/$1', ['filter' => 'permission:rekrutmen.manage']);
        $routes->post('(:num)/edit', 'RecruitmentController::update/$1', ['filter' => 'permission:rekrutmen.manage']);
        $routes->post('(:num)/hapus', 'RecruitmentController::delete/$1', ['filter' => 'permission:rekrutmen.manage']);
        $routes->get('(:num)/pendaftar', 'RecruitmentController::applications/$1');
        $routes->get('(:num)/pendaftar/ekspor', 'RecruitmentController::exportApplications/$1');
        $routes->get('(:num)/pendaftar/(:num)', 'RecruitmentController::application/$1/$2');
        $routes->post('(:num)/pendaftar/(:num)/status', 'RecruitmentController::updateApplicationStatus/$1/$2', ['filter' => 'permission:rekrutmen.manage']);
    });
});
