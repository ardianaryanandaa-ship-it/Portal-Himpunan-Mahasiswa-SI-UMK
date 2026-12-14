<?php
$currentUri = trim(uri_string(), '/');
$isLanding = ($isLanding ?? false) || $currentUri === '' || $currentUri === 'landing';
?>
<?= $this->include('frontend/partials/header', ['isLanding' => $isLanding]) ?>
<!--begin::Main-->
<!--begin::Root-->
<div class="d-flex flex-column flex-root">
	<?= $this->include('frontend/partials/navbar') ?>

	<!--begin::Content Section-->
	<?= $this->renderSection('content') ?>
	<!--end::Content Section-->

	<?= $this->include('frontend/partials/footer') ?>
</div>
<!--end::Root-->
