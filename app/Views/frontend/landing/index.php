<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
<main id="main-content">
    <!--begin::Header Section-->
    <div class="mb-0" id="home">
        <div class="hero-photo-bg">
            <?= $this->include('frontend/home/index') ?>
        </div>
    </div>

    <?= $this->include('frontend/about/index') ?>
    <?= $this->include('frontend/vision/index') ?>
    <?= $this->include('frontend/organization/index') ?>
    <?= $this->include('frontend/program/index') ?>
    <?= $this->include('frontend/events/index') ?>
    <?= $this->include('frontend/gallery/index') ?>
    <?= $this->include('frontend/news/index') ?>
    <?= $this->include('frontend/aspirasi/index') ?>
    <?= $this->include('frontend/faq/index') ?>
</main>
<?= $this->endSection() ?>
