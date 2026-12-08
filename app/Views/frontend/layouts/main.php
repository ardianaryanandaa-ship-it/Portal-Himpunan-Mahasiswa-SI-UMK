<?php
$currentUri = trim(uri_string(), '/');
$isLanding = $currentUri === '' || $currentUri === 'landing';
?>
<?= $this->include('frontend/partials/header', ['isLanding' => $isLanding]) ?>
<!--begin::Main-->
<!-- Layout utama menyatukan header, navbar, hero, konten section, dan footer halaman. -->
<!--begin::Root-->
<div class="d-flex flex-column flex-root">
	<?= $this->include('frontend/partials/navbar') ?>

	<!--begin::Header Section-->
	<?php if ($isLanding): ?>
		<div class="mb-0" id="home">
			<div class="hero-photo-bg">
				<?= $this->include('frontend/sections/beranda') ?>
			</div>
		</div>
	<?php endif; ?>

	<!--begin::Content Section-->
	<?= $this->renderSection('content') ?>
	<!--end::Content Section-->

	<?= $this->include('frontend/partials/footer') ?>
