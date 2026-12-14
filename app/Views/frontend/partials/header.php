<?php
$organization = config('Organization');
$currentPath  = trim(uri_string(), '/');
$isLanding    = ($isLanding ?? false) || $currentPath === '' || $currentPath === 'landing';
$frontendStylesheets = ['frontend-base.css'];

if ($isLanding) {
	$frontendStylesheets = array_merge($frontendStylesheets, [
		'frontend-beranda.css',
		'frontend-tentang.css',
		'frontend-visi-misi.css',
		'frontend-struktur.css',
		'frontend-program.css',
		'frontend-agenda.css',
		'frontend-galeri.css',
		'frontend-berita.css',
		'frontend-aspirasi.css',
		'frontend-faq.css',
	]);
} else {
	$frontendStylesheets[] = 'frontend-page.css';
	$currentMenu = explode('/', $currentPath)[0] ?? '';
	$pageStylesheets = [
		'tentang' => 'frontend-tentang.css',
		'berita' => 'frontend-berita.css',
		'agenda' => 'frontend-agenda.css',
		'galeri' => 'frontend-galeri.css',
		'struktur' => 'frontend-struktur.css',
		'proker' => 'frontend-program.css',
		'rekrutmen' => 'frontend-recruitment.css',
	];

	if (in_array($currentMenu, ['rekrutmen', 'berita', 'struktur', 'galeri'], true)) {
		$frontendStylesheets[] = 'frontend-beranda.css';
	}

	if (isset($pageStylesheets[$currentMenu])) {
		$frontendStylesheets[] = $pageStylesheets[$currentMenu];
	}

	if (str_starts_with($currentPath, 'struktur/departemen/')) {
		$frontendStylesheets[] = 'frontend-recruitment.css';
	}
}
?>
<!DOCTYPE html>
<html lang="id">
	<head>
		<title><?= esc($title ?? $organization->name . ' - ' . $organization->fullName) ?></title>
		<meta charset="utf-8" />
		<meta name="description" content="<?= esc($metaDescription ?? $organization->fullName . ' ' . $organization->university . '. ' . $organization->tagline) ?>" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta property="og:locale" content="id_ID" />
		<meta property="og:type" content="website" />
		<meta property="og:title" content="<?= esc($title ?? $organization->name, 'attr') ?>" />
		<meta property="og:site_name" content="<?= esc($organization->name, 'attr') ?>" />
		<link rel="icon" type="image/png" href="<?= esc(base_url('gambar/images.jpg'), 'attr') ?>" />
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
		<link href="<?= base_url('assets/plugins/global/plugins.bundle.css') ?>" rel="stylesheet" type="text/css" />
		<link href="<?= base_url('assets/css/style.bundle.css') ?>" rel="stylesheet" type="text/css" />
		<?php foreach ($frontendStylesheets as $stylesheet): ?>
			<link href="<?= base_url('assets/css/' . $stylesheet . '?v=20261213-05') ?>" rel="stylesheet" type="text/css" />
		<?php endforeach; ?>
		<link href="<?= base_url('assets/css/page-loader.css?v=20261213-06') ?>" rel="stylesheet" type="text/css" />
		<!--end::Global Stylesheets Bundle-->
		<script>if (window.top != window.self) { window.top.location.replace(window.self.location.href); }</script>
	</head>
	<body id="kt_body" class="bg-body position-relative"<?= $isLanding ? ' data-bs-spy="scroll" data-bs-target="#kt_landing_menu"' : '' ?>>
		<?= $this->include('frontend/partials/page_loader') ?>
		<script>var defaultThemeMode = "light"; var themeMode; if ( document.documentElement ) { if ( document.documentElement.hasAttribute("data-bs-theme-mode")) { themeMode = document.documentElement.getAttribute("data-bs-theme-mode"); } else { if ( localStorage.getItem("data-bs-theme") !== null ) { themeMode = localStorage.getItem("data-bs-theme"); } else { themeMode = defaultThemeMode; } } if (themeMode === "system") { themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"; } document.documentElement.setAttribute("data-bs-theme", themeMode); }</script>
