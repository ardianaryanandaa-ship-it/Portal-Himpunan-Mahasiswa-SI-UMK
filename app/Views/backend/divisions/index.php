<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('actions') ?>
    <div class="d-flex gap-2">
        <?php if (has_permission('struktur.manage')): ?>
            <a href="<?= site_url('admin/divisi/tambah') ?>" class="btn btn-primary">Tambah Divisi</a>
        <?php endif; ?>
    </div>
<?= $this->endSection() ?>

    <?= $this->section('scripts') ?>
    <script>
(function () {
    const modalElement = document.getElementById('adminAjaxModal');
    const modalTitle = document.getElementById('adminAjaxModalTitle');
    const modalBody = document.getElementById('adminAjaxModalBody');

    if (!modalElement || !modalTitle || !modalBody || !window.bootstrap) {
        console.error('Backend AJAX modal tidak dapat diinisialisasi.');
        return;
    }

    const modal = window.bootstrap.Modal.getOrCreateInstance(modalElement);
    const parser = new DOMParser();
    let activeLoadController = null;

    function parseDocument(markup) {
        return parser.parseFromString(markup, 'text/html');
    }

    function showModalError(message) {
        const existing = modalBody.querySelector('.admin-ajax-error');
        if (existing) existing.remove();

        const alert = document.createElement('div');
        alert.className = 'alert alert-danger admin-ajax-error';
        alert.setAttribute('role', 'alert');
        alert.textContent = message;
        modalBody.prepend(alert);
    }

    function showRequestError(message) {
        if (modalElement.classList.contains('show')) {
            showModalError(message);
            return;
        }

        if (window.Swal) {
            window.Swal.fire({ icon: 'error', title: 'Gagal', text: message });
            return;
        }

        window.alert(message);
    }

    function notifySuccess(message) {
        if (window.Swal) {
            window.Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: message,
                showConfirmButton: false,
                timer: 900,
                timerProgressBar: true
            });
        }
    }

    function notifyWarning(message) {
        if (window.Swal) {
            window.Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'warning',
                title: message,
                showConfirmButton: false,
                timer: 3500,
                timerProgressBar: true
            });
        }
    }

    async function refreshAdminContent(successMessage) {
        const currentContent = document.getElementById('adminContent');
        if (!currentContent) {
            throw new Error('Data berhasil disimpan, tetapi tampilan daftar tidak dapat diperbarui.');
        }

        currentContent.classList.add('admin-content-refreshing');
        currentContent.setAttribute('aria-busy', 'true');
        const status = document.createElement('div');
        status.className = 'admin-content-refresh-status';
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        status.innerHTML = '<span class="spinner-border spinner-border-sm text-primary" aria-hidden="true"></span><span>Memperbarui data...</span>';
        currentContent.prepend(status);

        try {
            const response = await fetch(window.location.href, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            });
            if (!response.ok) {
                throw new Error('Data berhasil disimpan, tetapi daftar tidak dapat diperbarui.');
            }

            const markup = await response.text();
            const sourceDocument = parseDocument(markup);
            const sourceContent = sourceDocument.getElementById('adminContent');
            if (!sourceContent) {
                throw new Error('Data berhasil disimpan, tetapi tampilan daftar tidak dapat diperbarui.');
            }

            currentContent.innerHTML = sourceContent.innerHTML;
            const pageTitle = sourceDocument.querySelector('title');
            if (pageTitle) document.title = pageTitle.textContent;
            updateCsrfInputs(sourceDocument);
            document.dispatchEvent(new CustomEvent('admin:content-refreshed'));
            const warningMessage = getFeedback(sourceDocument, '.alert-warning');
            if (warningMessage) {
                notifyWarning(warningMessage);
            } else {
                notifySuccess(successMessage || 'Perubahan berhasil disimpan.');
            }
        } finally {
            currentContent.classList.remove('admin-content-refreshing');
            currentContent.removeAttribute('aria-busy');
            const refreshStatus = currentContent.querySelector('.admin-content-refresh-status');
            if (refreshStatus) refreshStatus.remove();
        }
    }

    function getFeedback(document, selector) {
        const alert = document.querySelector(selector);
        return alert ? alert.textContent.trim().replace(/\s+/g, ' ') : '';
    }

    function updateCsrfInputs(sourceDocument) {
        const token = sourceDocument.querySelector('input[type="hidden"][name*="csrf"]');
        if (!token) return;

        window.document.querySelectorAll('input[type="hidden"][name*="csrf"]').forEach(function (input) {
            input.name = token.name;
            input.value = token.value;
        });
    }

    function updateCsrfToken(token) {
        if (!token || typeof token.name !== 'string' || typeof token.value !== 'string') return;

        window.document.querySelectorAll('input[type="hidden"][name*="csrf"]').forEach(function (input) {
            input.name = token.name;
            input.value = token.value;
        });
    }

    function appendStylesheet(href) {
        const existing = Array.from(document.querySelectorAll('link[rel="stylesheet"]')).some(function (link) {
            return link.href === href;
        });
        if (existing) return;

        const stylesheet = document.createElement('link');
        stylesheet.rel = 'stylesheet';
        stylesheet.href = href;
        document.head.appendChild(stylesheet);
    }

    function appendScript(src) {
        if (window.Quill) return Promise.resolve();

        const existing = Array.from(document.scripts).find(function (script) {
            return script.src === src;
        });
        if (existing && existing.dataset.loaded === 'true') {
            return Promise.resolve();
        }
        if (existing) {
            return new Promise(function (resolve, reject) {
                existing.addEventListener('load', resolve, { once: true });
                existing.addEventListener('error', reject, { once: true });
            });
        }

        return new Promise(function (resolve, reject) {
            const script = document.createElement('script');
            script.src = src;
            script.addEventListener('load', function () {
                script.dataset.loaded = 'true';
                resolve();
            }, { once: true });
            script.addEventListener('error', function () {
                script.remove();
                reject(new Error('Gagal memuat editor formulir.'));
            }, { once: true });
            document.body.appendChild(script);
        });
    }

    async function initializeModalResources(sourceDocument, responseUrl) {
        const stylesheets = Array.from(sourceDocument.querySelectorAll('link[rel="stylesheet"]'))
            .filter(function (link) {
                return link.href.includes('quill.snow.css');
            });
        stylesheets.forEach(function (link) {
            appendStylesheet(new URL(link.getAttribute('href'), responseUrl).href);
        });

        const libraries = Array.from(sourceDocument.querySelectorAll('script[src]'))
            .filter(function (script) {
                return script.getAttribute('src').includes('quill.min.js');
            });
        for (const script of libraries) {
            await appendScript(new URL(script.getAttribute('src'), responseUrl).href);
        }

        sourceDocument.querySelectorAll('script[data-admin-modal-init]').forEach(function (source) {
            const script = document.createElement('script');
            script.textContent = source.textContent;
            document.body.appendChild(script);
            script.remove();
        });
    }

    async function openModal(url) {
        if (activeLoadController) activeLoadController.abort();
        const controller = new AbortController();
        activeLoadController = controller;

        modalTitle.textContent = 'Memuat...';
        modalBody.innerHTML = '<div class="d-flex align-items-center justify-content-center py-12"><span class="spinner-border text-primary me-3" role="status" aria-hidden="true"></span><span class="text-muted">Memuat formulir...</span></div>';
        modal.show();

        try {
            const response = await fetch(url, {
                signal: controller.signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            });

            if (response.redirected && new URL(response.url).pathname.endsWith('/login')) {
                window.location.assign(response.url);
                return;
            }

            const markup = await response.text();
            if (controller.signal.aborted) return;
            const sourceDocument = parseDocument(markup);
            const sourceContent = sourceDocument.getElementById('adminContent');
            if (!response.ok || !sourceContent) {
                throw new Error(getFeedback(sourceDocument, '.alert-danger') || 'Formulir tidak dapat dimuat.');
            }

            const pageTitle = sourceContent.querySelector('h1');
            modalTitle.textContent = pageTitle ? pageTitle.textContent.trim() : 'Kelola Data';
            if (pageTitle && pageTitle.parentElement) pageTitle.parentElement.remove();
            modalBody.innerHTML = sourceContent.innerHTML;

            await initializeModalResources(sourceDocument, response.url);
            if (controller.signal.aborted) return;
        } catch (error) {
            if (error.name === 'AbortError') return;
            console.error('Gagal memuat formulir backend:', error);
            modalTitle.textContent = 'Gagal memuat';
            modalBody.innerHTML = '';
            showModalError(error.message || 'Terjadi kesalahan saat memuat formulir.');
        }
    }

    async function submitAjaxForm(form) {
        if (form.dataset.ajaxBusy === 'true') return;
        form.dataset.ajaxBusy = 'true';

        const submitButton = form.querySelector('button[type="submit"], input[type="submit"]');
        const originalButtonContent = submitButton ? submitButton.innerHTML : '';
        if (submitButton) {
            submitButton.disabled = true;
            if (submitButton.tagName === 'BUTTON') submitButton.textContent = 'Memproses...';
        }

        try {
            const response = await fetch(form.action || window.location.href, {
                method: form.method.toUpperCase(),
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html, application/json'
                }
            });
            if (response.redirected && new URL(response.url).pathname.endsWith('/login')) {
                window.location.assign(response.url);
                return;
            }
            const responseMarkup = await response.text();
            const responseDocument = parseDocument(responseMarkup);
            updateCsrfInputs(responseDocument);

            if (response.headers.get('content-type')?.includes('application/json')) {
                const result = JSON.parse(responseMarkup);
                updateCsrfToken(result.csrf);
                if (!response.ok || result.success === false) {
                    throw new Error(result.message || 'Data tidak dapat disimpan.');
                }
                modal.hide();
                await refreshAdminContent(result.message || 'Perubahan berhasil disimpan.');
                return;
            }

            const errorMessage = getFeedback(responseDocument, '.alert-danger');
            if (errorMessage || !response.ok) {
                throw new Error(errorMessage || 'Data tidak dapat disimpan. Periksa kembali isian formulir.');
            }

            const successMessage = getFeedback(responseDocument, '.alert-success');
            if (!response.redirected && !successMessage) {
                throw new Error('Server tidak mengonfirmasi perubahan data.');
            }

            modal.hide();
            await refreshAdminContent(successMessage || 'Perubahan berhasil disimpan.');
        } catch (error) {
            console.error('Pengiriman formulir backend gagal:', error);
            showRequestError(error.message || 'Terjadi kesalahan saat menyimpan data.');
        } finally {
            form.dataset.ajaxBusy = 'false';
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonContent;
            }
        }
    }

    function submitForm(form) {
        const submit = function () {
            submitAjaxForm(form);
        };

        if (!form.classList.contains('js-confirm-submit')) {
            submit();
            return;
        }

        window.Swal.fire({
            icon: 'question',
            title: form.dataset.confirmTitle || 'Konfirmasi',
            text: form.dataset.confirmText || 'Lanjutkan tindakan ini?',
            showCancelButton: true,
            confirmButtonText: form.dataset.confirmButton || 'Ya, lanjutkan',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(function (result) {
            if (result.isConfirmed) submit();
        });
    }

    modalBody.addEventListener('click', function (event) {
        const target = event.target instanceof Element ? event.target : event.target.parentElement;
        const link = target && target.closest('a[href]');
        if (!link || event.defaultPrevented) return;

        const url = new URL(link.href, window.location.href);
        if (url.origin === window.location.origin && url.pathname === window.location.pathname) {
            event.preventDefault();
            modal.hide();
        }
    });

    window.BackendAjax = {
        openModal: openModal,
        submitForm: submitForm
    };
})();
</script>
<script>
function initializeAdminDataTables() {
    if (typeof DataTable !== 'function') {
        console.error('DataTables belum tersedia untuk tabel backend.');
        return;
    }

    document.querySelectorAll('table.js-admin-datatable').forEach(function (table) {
        if (typeof DataTable.isDataTable === 'function' && DataTable.isDataTable(table)) {
            return;
        }

        if (table.querySelector('tbody td[colspan]')) {
            return;
        }

        const nonSortableColumns = Array.from(table.querySelectorAll('thead th'))
            .map(function (header, index) {
                return header.classList.contains('no-sort') ? index : -1;
            })
            .filter(function (index) {
                return index !== -1;
            });

        const options = {
            language: {
                search: 'Cari di tabel:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                infoFiltered: '(difilter dari _MAX_ data)',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data.',
                paginate: {
                    first: 'Pertama',
                    previous: 'Sebelumnya',
                    next: 'Berikutnya',
                    last: 'Terakhir'
                }
            },
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            order: []
        };

        if (nonSortableColumns.length > 0) {
            options.columnDefs = [{
                orderable: false,
                searchable: false,
                targets: nonSortableColumns
            }];
        }

        const dataTable = new DataTable(table, options);
        initializeTableSelection(table, dataTable);
    });

    function initializeTableSelection(table, dataTable) {
        if (!table.dataset.selectionUrl) {
            return;
        }

        const card = table.closest('.card');
        const form = card && card.querySelector('[data-selection-form]');
        const selectAll = table.querySelector('[data-select-all]');
        const selectedInputs = form && form.querySelector('[data-selected-inputs]');
        const selectedCount = form && form.querySelector('[data-selected-count]');
        const deleteButton = form && form.querySelector('[data-submit-selection]');
        const clearButton = form && form.querySelector('[data-clear-selection]');

        if (!form || !selectAll || !selectedInputs || !selectedCount || !deleteButton || !clearButton) {
            console.error('Kontrol pilihan tabel tidak lengkap.');
            return;
        }

        const selectedIds = new Set();
        const filteredCheckboxes = function () {
            return dataTable.rows({ search: 'applied' }).nodes().toArray()
                .map(function (row) {
                    return row.querySelector('[data-row-select]');
                })
                .filter(Boolean);
        };

        const updateSelection = function () {
            dataTable.rows().nodes().toArray().forEach(function (row) {
                const checkbox = row.querySelector('[data-row-select]');
                if (checkbox) checkbox.checked = selectedIds.has(checkbox.value);
            });

            const matchingCheckboxes = filteredCheckboxes().filter(function (checkbox) {
                return !checkbox.disabled;
            });
            const selectedMatching = matchingCheckboxes.filter(function (checkbox) {
                return selectedIds.has(checkbox.value);
            }).length;

            selectAll.disabled = matchingCheckboxes.length === 0;
            selectAll.checked = matchingCheckboxes.length > 0 && selectedMatching === matchingCheckboxes.length;
            selectAll.indeterminate = selectedMatching > 0 && selectedMatching < matchingCheckboxes.length;
            form.hidden = selectedIds.size === 0;
            selectedCount.textContent = String(selectedIds.size);
            deleteButton.disabled = selectedIds.size === 0;

            selectedInputs.replaceChildren();
            selectedIds.forEach(function (id) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                selectedInputs.appendChild(input);
            });
        };

        table.addEventListener('change', function (event) {
            const target = event.target instanceof Element ? event.target : null;
            const rowCheckbox = target && target.closest('[data-row-select]');

            if (rowCheckbox && !rowCheckbox.disabled) {
                if (rowCheckbox.checked) {
                    selectedIds.add(rowCheckbox.value);
                } else {
                    selectedIds.delete(rowCheckbox.value);
                }
                updateSelection();
                return;
            }

            if (target === selectAll) {
                filteredCheckboxes().forEach(function (checkbox) {
                    if (checkbox.disabled) return;
                    if (selectAll.checked) {
                        selectedIds.add(checkbox.value);
                    } else {
                        selectedIds.delete(checkbox.value);
                    }
                });
                updateSelection();
            }
        });

        clearButton.addEventListener('click', function () {
            selectedIds.clear();
            updateSelection();
        });

        dataTable.on('draw', updateSelection);
        updateSelection();
    }
}

document.addEventListener('DOMContentLoaded', initializeAdminDataTables);
document.addEventListener('admin:content-refreshed', initializeAdminDataTables);
</script>
    <script>
    (function () {
        const linkSelector = 'a[href*="/admin/divisi/tambah"], a[href*="/admin/divisi/"][href*="/edit"]';
        const formSelector = 'form[action*="/admin/divisi/"][method="post"]';

        document.addEventListener('click', function (event) {
            const target = event.target instanceof Element ? event.target : event.target.parentElement;
            const link = target && target.closest(linkSelector);
            if (!link || event.defaultPrevented || link.target || link.hasAttribute('download')) return;
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

            event.preventDefault();
            window.BackendAjax.openModal(link.href);
        });

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (event.defaultPrevented || !(form instanceof HTMLFormElement) || !form.matches(formSelector)) return;

            event.preventDefault();
            window.BackendAjax.submitForm(form);
        });
    })();
    </script>
    <script>
    (function () {
        const formSelector = 'form[action*="/admin/divisi/"]';
        let previewObjectUrl = null;

        function updatePreviewText(form) {
            const name = form.querySelector('[name="name"]');
            const description = form.querySelector('[name="description"]');
            const type = form.querySelector('[name="division_type"]');
            const categoryPreview = form.querySelector('[data-organization-poster-category]');
            const titlePreview = form.querySelector('[data-organization-poster-title]');
            const descriptionPreview = form.querySelector('[data-organization-poster-description]');

            if (categoryPreview && type) {
                categoryPreview.textContent = type.value === 'bph' ? 'BPH HIMA SI UMK' : 'DEPARTEMEN HIMA SI';
            }
            if (titlePreview && name) {
                titlePreview.textContent = name.value.trim() || 'Nama Departemen';
            }
            if (descriptionPreview && description) {
                descriptionPreview.textContent = description.value.trim() || 'Deskripsi departemen akan tampil di landing.';
            }
        }

        document.addEventListener('input', function (event) {
            const field = event.target;
            if (!(field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement)) return;

            const form = field.closest(formSelector);
            if (form) updatePreviewText(form);
        });

        document.addEventListener('change', function (event) {
            const field = event.target;
            if (!(field instanceof HTMLInputElement || field instanceof HTMLSelectElement)) return;

            const form = field.closest(formSelector);
            if (!form) return;

            if (field.matches('[name="division_type"]')) {
                updatePreviewText(form);
                return;
            }

            const previewImage = form.querySelector('[data-organization-poster-image]');
            const placeholder = form.querySelector('[data-organization-poster-placeholder]');
            const previewError = form.querySelector('[data-organization-poster-error]');

            if (!previewImage || !placeholder) return;

            if (field.matches('[data-organization-poster-input]')) {
                const file = field.files && field.files[0];
                if (!file) return;

                if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = URL.createObjectURL(file);
                const objectUrl = previewObjectUrl;

                previewImage.hidden = false;
                placeholder.hidden = true;
                if (previewError) previewError.hidden = true;

                const removeCheckbox = form.querySelector('[data-organization-poster-remove]');
                if (removeCheckbox) removeCheckbox.checked = false;

                previewImage.onload = function () {
                    URL.revokeObjectURL(objectUrl);
                    if (previewObjectUrl === objectUrl) previewObjectUrl = null;
                };
                previewImage.onerror = function () {
                    URL.revokeObjectURL(objectUrl);
                    if (previewObjectUrl === objectUrl) previewObjectUrl = null;
                    previewImage.hidden = true;
                    placeholder.textContent = 'File ini tidak dapat ditampilkan sebagai poster.';
                    placeholder.hidden = false;
                    if (previewError) previewError.hidden = false;
                };
                previewImage.src = objectUrl;
                return;
            }

            if (field.matches('[data-organization-poster-remove]')) {
                const fileInput = form.querySelector('[data-organization-poster-input]');
                if (fileInput && fileInput.files.length > 0) return;

                if (field.checked) {
                    previewImage.hidden = true;
                    placeholder.textContent = 'Poster ini akan dihapus saat disimpan.';
                    placeholder.hidden = false;
                } else if (previewImage.dataset.initialSrc) {
                    previewImage.src = previewImage.dataset.initialSrc;
                    previewImage.hidden = false;
                    placeholder.hidden = true;
                }
            }
        });
    })();
    </script>
    <?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card card-flush">
    <div class="card-header border-0 pt-6">
        <h2 class="card-title fw-bold">Daftar Divisi</h2>
    </div>
    <div class="card-body pt-0">
        <?php if (has_permission('struktur.manage')): ?>
            <?= view('backend/layouts/partials/selection_toolbar', ['action' => site_url('admin/divisi/hapus-pilihan')]) ?>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-row-dashed gy-5 align-middle js-admin-datatable" <?= has_permission('struktur.manage') ? 'data-selection-url="' . esc(site_url('admin/divisi/hapus-pilihan'), 'attr') . '"' : '' ?>>
                <thead>
                    <tr class="fw-bold fs-8 text-uppercase text-gray-500">
                        <?php if (has_permission('struktur.manage')): ?>
                            <th class="no-sort admin-select-column">
                                <label class="admin-select-all">
                                    <input type="checkbox" class="form-check-input" data-select-all aria-label="Pilih semua divisi" <?= $divisions === [] ? 'disabled' : '' ?>>
                                    <span>Pilih</span>
                                </label>
                            </th>
                        <?php endif; ?>
                        <th>Urutan</th>
                        <th>Divisi</th>
                        <th>Jenis</th>
                        <th class="no-sort">Poster</th>
                        <th>Deskripsi</th>
                        <th class="text-end no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($divisions as $division): ?>
                        <tr>
                            <?php if (has_permission('struktur.manage')): ?>
                                <td class="admin-select-column">
                                    <input type="checkbox" class="form-check-input" data-row-select value="<?= (int) $division['id'] ?>" aria-label="Pilih divisi">
                                </td>
                            <?php endif; ?>
                            <td class="text-muted"><?= (int) $division['sort_order'] ?></td>
                            <td class="fw-bold text-gray-900"><?= esc($division['name']) ?></td>
                            <td>
                                <?= ($division['division_type'] ?? 'department') === 'bph' ? 'BPH' : 'Departemen' ?>
                            </td>
                            <td>
                                <?php if (! empty($division['poster_image'])): ?>
                                    <img src="<?= esc(base_url($division['poster_image']), 'attr') ?>" alt="" class="division-poster-table-thumb" loading="lazy">
                                <?php else: ?>
                                    <span class="division-poster-table-placeholder" aria-label="Poster belum ditambahkan">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted fs-7"><?= esc(mb_strimwidth((string) $division['description'], 0, 120, '...')) ?></td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <?php if (has_permission('struktur.manage')): ?>
                                        <a href="<?= site_url('admin/divisi/' . $division['id'] . '/edit') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Edit" aria-label="Edit divisi <?= esc($division['name'], 'attr') ?>">
                                            <i class="ki-duotone ki-notepad-edit fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                        </a>
                                        <form method="post" action="<?= site_url('admin/divisi/' . $division['id'] . '/hapus') ?>" class="js-confirm-submit" data-confirm-title="Hapus divisi?" data-confirm-text="Divisi hanya bisa dihapus jika tidak memiliki anggota." data-confirm-button="Ya, hapus">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-icon btn-light-danger" title="Hapus" aria-label="Hapus divisi <?= esc($division['name'], 'attr') ?>">
                                                <i class="ki-duotone ki-trash fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($divisions === []): ?>
                        <tr><td colspan="<?= has_permission('struktur.manage') ? '7' : '6' ?>" class="text-center text-muted py-10">Belum ada divisi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
