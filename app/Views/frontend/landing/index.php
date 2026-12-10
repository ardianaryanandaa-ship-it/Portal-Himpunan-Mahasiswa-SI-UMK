<?= $this->extend('frontend/layouts/main') ?>

<?= $this->section('content') ?>
    <?= $this->include('frontend/about/index') ?>
    <?= $this->include('frontend/vision/index') ?>
    <?= $this->include('frontend/organization/index') ?>
    <?= $this->include('frontend/program/index') ?>
    <?= $this->include('frontend/events/index') ?>
    <?= $this->include('frontend/gallery/index') ?>
    <?= $this->include('frontend/news/index') ?>
    <?= $this->include('frontend/aspirasi/index') ?>
    <?= $this->include('frontend/faq/index') ?>
<?= $this->endSection() ?>
