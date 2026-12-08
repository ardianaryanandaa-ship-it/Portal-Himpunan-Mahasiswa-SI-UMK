<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('actions') ?>
    <?php $exportQuery = http_build_query(array_filter(['q' => $keyword, 'status' => $filterStatus, 'category' => $filterCategory])); ?>
    <?php if (has_permission('aspirasi.view')): ?>
        <a href="<?= site_url('admin/aspirasi/ekspor') . ($exportQuery ? '?' . $exportQuery : '') ?>" class="btn btn-light-success">
            <i class="ki-duotone ki-file-down fs-4 me-1"><span class="path1"></span><span class="path2"></span></i>
            Ekspor CSV
        </a>
    <?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row g-4 mb-6">
    <?php
    $cards = [
        'all'         => ['Semua', 'primary'],
        'pending'     => ['Menunggu', 'warning'],
        'read'        => ['Dibaca', 'info'],
        'followed_up' => ['Ditindaklanjuti', 'success'],
        'published'   => ['Ditampilkan', 'dark'],
    ];
    ?>
    <?php foreach ($cards as $key => [$label, $color]): ?>
        <div class="col-6 col-md">
            <div class="card card-flush h-100">
                <div class="card-body py-5">
                    <div class="text-<?= esc($color) ?> fs-2 fw-bold"><?= (int) $counts[$key] ?></div>
                    <div class="text-gray-700 fw-semibold fs-7"><?= esc($label) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card card-flush">
    <div class="card-header border-0 pt-6">
        <h2 class="card-title fw-bold">Daftar Aspirasi</h2>
    </div>
    <div class="card-body pt-2">
        <form method="get" action="<?= site_url('admin/aspirasi') ?>" class="admin-filter-form">
            <input type="search" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm form-control-solid" placeholder="Cari subjek, pesan, nama, NIM...">
            <select name="status" class="form-select form-select-sm form-select-solid">
                <option value="">Semua status</option>
                <?php foreach ($statuses as $value => $label): ?>
                    <option value="<?= esc($value, 'attr') ?>" <?= $filterStatus === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="category" class="form-select form-select-sm form-select-solid">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $value => $label): ?>
                    <option value="<?= esc($value, 'attr') ?>" <?= $filterCategory === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="<?= site_url('admin/aspirasi') ?>" class="btn btn-sm btn-light">Reset</a>
        </form>

        <?php if (has_permission('aspirasi.manage')): ?>
            <?= view('backend/layouts/partials/selection_toolbar', ['action' => site_url('admin/aspirasi/hapus-pilihan')]) ?>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-row-dashed align-middle gy-5 js-admin-datatable" <?= has_permission('aspirasi.manage') ? 'data-selection-url="' . esc(site_url('admin/aspirasi/hapus-pilihan'), 'attr') . '"' : '' ?>>
                <thead>
                    <tr class="fw-bold fs-8 text-uppercase text-gray-500">
                        <?php if (has_permission('aspirasi.manage')): ?>
                            <th class="no-sort admin-select-column">
                                <label class="admin-select-all">
                                    <input type="checkbox" class="form-check-input" data-select-all aria-label="Pilih semua aspirasi" <?= $aspirations === [] ? 'disabled' : '' ?>>
                                    <span>Pilih</span>
                                </label>
                            </th>
                        <?php endif; ?>
                        <th>Tanggal</th>
                        <th>Pengirim</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tampilan</th>
                        <th class="text-end no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($aspirations as $aspiration): ?>
                        <?php
                        $statusColors = ['pending' => 'warning', 'read' => 'info', 'followed_up' => 'success'];
                        $sender = (int) $aspiration['is_anonymous'] === 1 ? 'Anonim' : ($aspiration['name'] ?: 'Tanpa Nama');
                        ?>
                        <tr>
                            <?php if (has_permission('aspirasi.manage')): ?>
                                <td class="admin-select-column"><input type="checkbox" class="form-check-input" data-row-select value="<?= (int) $aspiration['id'] ?>" aria-label="Pilih aspirasi"></td>
                            <?php endif; ?>
                            <td class="text-gray-700 fs-7"><?= esc(date('d/m/Y H:i', strtotime($aspiration['created_at']))) ?></td>
                            <td>
                                <div class="fw-bold text-gray-900"><?= esc($sender) ?></div>
                                <?php if ((int) $aspiration['is_anonymous'] !== 1 && $aspiration['nim']): ?>
                                    <div class="fs-8 text-muted">NIM <?= esc($aspiration['nim']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold text-gray-800"><?= esc($aspiration['subject']) ?></td>
                            <td class="fs-7"><?= esc($categories[$aspiration['category']] ?? ucfirst($aspiration['category'])) ?></td>
                            <td><span class="badge badge-light-<?= esc($statusColors[$aspiration['status']] ?? 'secondary') ?>"><?= esc($statuses[$aspiration['status']] ?? ucfirst($aspiration['status'])) ?></span></td>
                            <td>
                                <?php if ((int) $aspiration['is_published'] === 1): ?>
                                    <span class="badge badge-light-primary">Ditampilkan</span>
                                <?php else: ?>
                                    <span class="badge badge-light-secondary">Tidak</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= site_url('admin/aspirasi/' . $aspiration['id']) ?>" class="btn btn-sm btn-icon btn-light-primary" title="Lihat detail" aria-label="Lihat detail aspirasi <?= esc($aspiration['subject'], 'attr') ?>">
                                    <i class="ki-duotone ki-eye fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($aspirations === []): ?>
                        <tr><td colspan="<?= has_permission('aspirasi.manage') ? '8' : '7' ?>" class="text-center text-muted py-10">Tidak ada aspirasi sesuai filter.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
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
    const aspirationPath = new URL(<?= json_encode(site_url('admin/aspirasi')) ?>, window.location.href).pathname.replace(/\/$/, '');
    const formSelector = 'form[action*="/admin/aspirasi/"][method="post"]';

    function isAspirationsDetailLink(link) {
        const path = new URL(link.href, window.location.href).pathname;
        return path.startsWith(aspirationPath + '/') && /^\d+\/?$/.test(path.slice(aspirationPath.length + 1));
    }

    document.addEventListener('click', function (event) {
        const target = event.target instanceof Element ? event.target : event.target.parentElement;
        const link = target && target.closest('a[href]');
        if (!link || !isAspirationsDetailLink(link) || event.defaultPrevented || link.target) return;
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
<?= $this->endSection() ?>
