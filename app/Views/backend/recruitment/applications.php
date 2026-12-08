<?= $this->extend('backend/layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-6">
    <div>
        <h2 class="fs-3 fw-bold text-gray-900 mb-1"><?= esc($period['title']) ?></h2>
        <div class="text-muted">Daftar pelamar open recruitment</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if (has_permission('rekrutmen.applications.print')): ?>
            <a href="<?= site_url('admin/rekrutmen/' . $period['id'] . '/pelamar/cetak') ?>" target="_blank" rel="noopener" class="btn btn-light-primary">
                <i class="ki-duotone ki-printer fs-4 me-1" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                Cetak seluruh pelamar
            </a>
        <?php endif; ?>
        <a href="<?= site_url('admin/rekrutmen') ?>" class="btn btn-light">Kembali ke periode</a>
    </div>
</div>

<div class="card card-flush">
    <div class="card-body pt-6">
        <form method="get" action="<?= site_url('admin/rekrutmen/' . $period['id'] . '/pelamar') ?>" class="admin-filter-form mb-6">
            <input type="search" name="q" value="<?= esc($keyword) ?>" class="form-control form-control-sm form-control-solid" placeholder="Cari nama, NIM, email...">
            <select name="status" class="form-select form-select-sm form-select-solid">
                <option value="">Semua status</option>
                <?php foreach ($statuses as $value => $label): ?>
                    <option value="<?= esc($value, 'attr') ?>" <?= $filterStatus === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="<?= site_url('admin/rekrutmen/' . $period['id'] . '/pelamar') ?>" class="btn btn-sm btn-light">Reset</a>
        </form>

        <div class="table-responsive">
            <table class="table table-row-dashed align-middle gy-5">
                <thead>
                    <tr class="fw-bold fs-8 text-uppercase text-gray-500">
                        <th>Pendaftar</th>
                        <th>Kontak</th>
                        <th>Tanggal mendaftar</th>
                        <th>Berkas</th>
                        <th>Status seleksi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $statusColors = ['pending' => 'warning', 'document_review' => 'info', 'interview' => 'primary', 'accepted' => 'success', 'rejected' => 'danger']; ?>
                    <?php foreach ($applications as $application): ?>
                        <?php
                        $listQuery = array_filter(['q' => $keyword, 'status' => $filterStatus], static fn ($value) => $value !== '');
                        $queryString = $listQuery !== [] ? '?' . http_build_query($listQuery) : '';
                        $detailUrl = site_url('admin/rekrutmen/' . $period['id'] . '/pelamar/' . $application['id']) . $queryString;
                        $deleteUrl = site_url('admin/rekrutmen/' . $period['id'] . '/pelamar/' . $application['id'] . '/hapus') . $queryString;
                        ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-gray-900"><?= esc($application['name']) ?></div>
                                <div class="text-muted fs-7">NIM <?= esc($application['nim']) ?></div>
                                <div class="text-muted fs-8"><?= esc($application['study_program'] ?: '-') ?></div>
                                <?php if (! empty($application['motivation'])): ?>
                                    <div class="text-muted fs-8 mt-2" style="max-width:420px">
                                        <?= esc(mb_substr(trim((string) $application['motivation']), 0, 120)) ?><?= mb_strlen(trim((string) $application['motivation'])) > 120 ? '...' : '' ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="mailto:<?= esc($application['email'], 'attr') ?>" class="d-block"><?= esc($application['email']) ?></a>
                                <a href="tel:<?= esc($application['phone'], 'attr') ?>" class="text-muted fs-8"><?= esc($application['phone']) ?></a>
                            </td>
                            <td class="text-muted fs-7 text-nowrap">
                                <?= ! empty($application['created_at']) ? esc(date('d/m/Y H:i', strtotime($application['created_at']))) : '-' ?>
                            </td>
                            <td>
                                <span class="badge badge-light-<?= ! empty($application['cv']) ? 'success' : 'secondary' ?> mb-1">CV <?= ! empty($application['cv']) ? 'tersedia' : 'belum ada' ?></span>
                                <span class="badge badge-light-<?= ! empty($application['ktm']) ? 'success' : 'secondary' ?>">KTM <?= ! empty($application['ktm']) ? 'tersedia' : 'belum ada' ?></span>
                            </td>
                            <td><span class="badge badge-light-<?= esc($statusColors[$application['status']] ?? 'secondary') ?>"><?= esc($statuses[$application['status']] ?? ucfirst($application['status'])) ?></span></td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                    <a href="<?= esc($detailUrl, 'attr') ?>" class="btn btn-sm btn-icon btn-light-primary" title="Lihat detail" aria-label="Lihat detail pelamar <?= esc($application['name'], 'attr') ?>">
                                        <i class="ki-duotone ki-eye fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                    </a>
                                    <?php if (has_permission('rekrutmen.applications.delete')): ?>
                                        <form method="post" action="<?= esc($deleteUrl, 'attr') ?>" class="js-confirm-submit" data-confirm-title="Hapus pelamar?" data-confirm-text="Data pelamar beserta berkas CV dan KTM akan dihapus permanen." data-confirm-button="Ya, hapus">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-icon btn-light-danger" title="Hapus" aria-label="Hapus pelamar <?= esc($application['name'], 'attr') ?>">
                                                <i class="ki-duotone ki-trash fs-4" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($applications === []): ?>
                        <tr><td colspan="6" class="text-center text-muted py-10">Belum ada pelamar sesuai filter.</td></tr>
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
(function () {
    const formSelector = 'form[action*="/admin/rekrutmen/"][method="post"]';

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (event.defaultPrevented || !(form instanceof HTMLFormElement) || !form.matches(formSelector)) return;

        event.preventDefault();
        window.BackendAjax.submitForm(form);
    });
})();
</script>
<?= $this->endSection() ?>
