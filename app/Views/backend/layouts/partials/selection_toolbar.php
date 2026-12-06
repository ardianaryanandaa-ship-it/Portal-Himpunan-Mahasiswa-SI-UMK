<form
    method="post"
    action="<?= esc($action, 'attr') ?>"
    class="admin-selection-toolbar js-confirm-submit"
    data-selection-form
    data-confirm-title="Hapus data terpilih?"
    data-confirm-text="Data yang dipilih akan dihapus sesuai aturan modul."
    data-confirm-button="Ya, hapus"
    hidden
>
    <?= csrf_field() ?>
    <span class="badge badge-light-primary fs-7"><span data-selected-count>0</span> data dipilih</span>
    <div class="admin-selection-actions">
        <button type="button" class="btn btn-sm btn-light" data-clear-selection>Batal pilih semua</button>
        <button type="submit" class="btn btn-sm btn-danger" data-submit-selection disabled>Hapus dipilih</button>
    </div>
    <div data-selected-inputs></div>
</form>
