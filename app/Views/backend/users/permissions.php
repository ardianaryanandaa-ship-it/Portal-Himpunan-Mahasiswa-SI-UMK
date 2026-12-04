<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('content') ?>
<div class="alert alert-info">
    Super Admin selalu memiliki akses penuh. Pengaturan di bawah ini berlaku untuk Admin dan User.
    Kelola Pengguna dan Role &amp; Permission hanya dapat diakses Super Admin.
    Akses Dashboard menampilkan ringkasan umum, tetapi tidak memberi akses ke halaman modul tanpa izin modulnya.
</div>
<form method="post" action="<?= site_url('admin/peran') ?>">
    <?= csrf_field() ?>
    <div class="card card-flush">
        <div class="card-header border-0 pt-6">
            <div>
                <h2 class="card-title fw-bold">Hak Akses Role</h2>
                <div class="text-muted fs-7 mt-1">Kelola otomatis mencakup akses lihat. Kelola Pengguna dan Role &amp; Permission hanya untuk Super Admin.</div>
            </div>
        </div>
        <div class="card-body pt-2">
            <div class="table-responsive">
                <table class="table table-row-dashed align-middle gy-5">
                    <thead>
                        <tr class="fw-bold fs-8 text-uppercase text-gray-500">
                            <th>Fitur</th>
                            <?php foreach ($roles as $role): ?>
                                <th class="text-center"><?= esc($role['name']) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($permissions as $permission => $label): ?>
                            <tr>
                                <td class="fw-semibold text-gray-800"><?= esc($label) ?></td>
                                <?php foreach ($roles as $role): ?>
                                    <?php $roleId = (int) $role['id']; ?>
                                    <td class="text-center">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="permissions[<?= $roleId ?>][]"
                                            value="<?= esc($permission, 'attr') ?>"
                                            <?= isset($assigned[$roleId][$permission]) ? 'checked' : '' ?>
                                            aria-label="<?= esc($role['name'] . ': ' . $label) ?>"
                                        >
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Simpan Hak Akses</button>
        </div>
    </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    const formSelector = 'form[action*="/admin/peran"][method="post"]';

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (event.defaultPrevented || !(form instanceof HTMLFormElement) || !form.matches(formSelector)) return;

        event.preventDefault();
        window.BackendAjax.submitForm(form);
    });
})();
</script>
<?= $this->endSection() ?>
