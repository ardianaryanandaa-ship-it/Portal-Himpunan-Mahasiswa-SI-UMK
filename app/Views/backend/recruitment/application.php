<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-6">
    <div>
        <h2 class="fs-3 fw-bold text-gray-900 mb-1"><?= esc($application['name']) ?></h2>
        <div class="text-muted"><?= esc($period['title']) ?></div>
    </div>
    <a href="<?= esc($returnUrl, 'attr') ?>" class="btn btn-light">Kembali ke daftar pelamar</a>
</div>

<div class="row g-6">
    <div class="col-lg-7">
        <div class="card card-flush h-100">
            <div class="card-header">
                <h3 class="card-title fw-bold">Informasi pendaftar</h3>
            </div>
            <div class="card-body pt-0">
                <div class="row g-5">
                    <div class="col-md-6">
                        <div class="text-muted fs-7 mb-1">Nama lengkap</div>
                        <div class="fw-semibold text-gray-900"><?= esc($application['name']) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted fs-7 mb-1">NIM</div>
                        <div class="fw-semibold text-gray-900"><?= esc($application['nim']) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted fs-7 mb-1">Program studi</div>
                        <div class="fw-semibold text-gray-900"><?= esc($application['study_program'] ?: '-') ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted fs-7 mb-1">Tanggal mendaftar</div>
                        <div class="fw-semibold text-gray-900"><?= esc(date('d/m/Y H:i', strtotime($application['created_at']))) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted fs-7 mb-1">Email</div>
                        <a href="mailto:<?= esc($application['email'], 'attr') ?>"><?= esc($application['email']) ?></a>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted fs-7 mb-1">Nomor telepon</div>
                        <a href="tel:<?= esc($application['phone'], 'attr') ?>"><?= esc($application['phone']) ?></a>
                    </div>
                    <div class="col-12">
                        <div class="text-muted fs-7 mb-1">Motivasi bergabung</div>
                        <div class="text-gray-800 text-break"><?= nl2br(esc($application['motivation'] ?? '-')) ?></div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted fs-7 mb-2">CV</div>
                        <?php if (! empty($application['cv'])): ?>
                            <a href="<?= site_url('admin/rekrutmen/' . $period['id'] . '/pelamar/' . $application['id'] . '/cv') ?>" class="btn btn-sm btn-light-primary">
                                Unduh CV
                            </a>
                        <?php else: ?>
                            <span class="text-muted">CV belum tersedia.</span>
                        <?php endif; ?>
                    </div>
                    <div class="col-12">
                        <div class="text-muted fs-7 mb-2">Kartu Tanda Mahasiswa (KTM)</div>
                        <?php if (! empty($application['ktm'])): ?>
                            <a href="<?= site_url('admin/rekrutmen/' . $period['id'] . '/pelamar/' . $application['id'] . '/ktm') ?>" class="btn btn-sm btn-light-primary">
                                Unduh KTM
                            </a>
                        <?php else: ?>
                            <span class="text-muted">KTM belum tersedia.</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-flush">
            <div class="card-header">
                <h3 class="card-title fw-bold">Status seleksi</h3>
            </div>
            <div class="card-body pt-0">
                <?php $statusColors = ['pending' => 'warning', 'document_review' => 'info', 'interview' => 'primary', 'accepted' => 'success', 'rejected' => 'danger']; ?>
                <div class="mb-5">
                    <span class="badge badge-light-<?= esc($statusColors[$application['status']] ?? 'secondary') ?> fs-6">
                        <?= esc($statuses[$application['status']] ?? ucfirst($application['status'])) ?>
                    </span>
                </div>
                <?php if (has_permission('rekrutmen.manage')): ?>
                    <form method="post" action="<?= site_url('admin/rekrutmen/' . $period['id'] . '/pelamar/' . $application['id'] . '/status') ?>">
                        <?= csrf_field() ?>
                        <label for="applicationStatus" class="form-label fw-semibold">Perbarui status</label>
                        <select id="applicationStatus" name="status" class="form-select form-select-solid mb-4">
                            <?php foreach ($statuses as $value => $label): ?>
                                <option value="<?= esc($value, 'attr') ?>" <?= $application['status'] === $value ? 'selected' : '' ?>>
                                    <?= esc($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
