<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('content') ?>

<?php
$cards = [
    [
        'label' => 'Aspirasi Baru',
        'value' => $stats['aspirations_pending'],
        'hint'  => 'Total ' . $stats['aspirations_all'] . ' aspirasi masuk',
        'icon'  => 'ki-messages',
        'color' => 'warning',
        'permission' => 'aspirasi.view',
        'link'  => has_permission('aspirasi.view') ? site_url('admin/aspirasi?status=pending') : null,
    ],
    [
        'label' => 'Berita Terbit',
        'value' => $stats['news_published'],
        'hint'  => 'Konten berita publik',
        'icon'  => 'ki-notepad-edit',
        'color' => 'primary',
        'permission' => 'berita.view',
        'link'  => has_permission('berita.view') ? site_url('admin/berita') : null,
    ],
    [
        'label' => 'Event Mendatang',
        'value' => $stats['events_upcoming'],
        'hint'  => 'Event terbit dengan jadwal mendatang',
        'icon'  => 'ki-calendar',
        'color' => 'success',
        'permission' => 'event.view',
        'link'  => has_permission('event.view') ? site_url('admin/event') : null,
    ],
];
?>

<div class="row g-5 mb-6">
    <?php foreach ($cards as $card): ?>
        <div class="col-sm-6 col-xl-4">
            <div class="card card-flush h-100 shadow-sm">
                <div class="card-body p-6">
                    <div class="d-flex align-items-start justify-content-between mb-4">
                        <div class="admin-stat-icon bg-light-<?= esc($card['color']) ?>">
                            <i class="ki-duotone <?= esc($card['icon']) ?> fs-2 text-<?= esc($card['color']) ?>">
                                <span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span>
                            </i>
                        </div>
                        <?php if ($card['link']): ?>
                            <a href="<?= esc($card['link'], 'attr') ?>" class="btn btn-sm btn-icon btn-light-primary" aria-label="Buka <?= esc($card['label'], 'attr') ?>">
                                <i class="ki-duotone ki-arrow-right fs-4"><span class="path1"></span><span class="path2"></span></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="fs-2hx fw-bold text-gray-900"><?= esc((string) $card['value']) ?></div>
                    <div class="fw-semibold text-gray-700 mb-1"><?= esc($card['label']) ?></div>
                    <div class="text-muted fs-8"><?= esc($card['hint']) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-6">
    <div class="col-lg-7">
        <div class="card card-flush h-100">
            <div class="card-header border-0 pt-6">
                <h2 class="card-title fw-bold">Aspirasi Terbaru</h2>
                <?php if (has_permission('aspirasi.view')): ?>
                    <a href="<?= site_url('admin/aspirasi') ?>" class="btn btn-sm btn-light-primary">Lihat Semua</a>
                <?php endif; ?>
            </div>
            <div class="card-body pt-2">
                <div class="table-responsive">
                    <table class="table table-row-dashed gy-4 mb-0">
                        <thead>
                            <tr class="fw-bold fs-8 text-uppercase text-gray-500">
                                <th>Pengirim</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($latestAspirations as $aspiration): ?>
                                <?php
                                $statusMap = [
                                    'pending'     => ['warning', 'Menunggu'],
                                    'read'        => ['info', 'Dibaca'],
                                    'followed_up' => ['success', 'Ditindaklanjuti'],
                                ];
                                [$color, $label] = $statusMap[$aspiration['status']] ?? ['secondary', ucfirst($aspiration['status'])];
                                ?>
                                <tr>
                                    <td class="fw-semibold text-gray-800"><?= esc($aspiration['is_anonymous'] ? 'Anonim' : ($aspiration['name'] ?: 'Tanpa Nama')) ?></td>
                                    <td>
                                        <?php if (has_permission('aspirasi.view')): ?>
                                            <a href="<?= site_url('admin/aspirasi/' . $aspiration['id']) ?>" class="text-gray-900 text-hover-primary fw-semibold"><?= esc($aspiration['subject']) ?></a>
                                        <?php else: ?>
                                            <?= esc($aspiration['subject']) ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge badge-light-<?= esc($color) ?>"><?= esc($label) ?></span></td>
                                    <td class="text-muted fs-7"><?= esc(date('d/m/Y', strtotime($aspiration['created_at']))) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($latestAspirations === []): ?>
                                <tr><td colspan="4" class="text-center text-muted py-8">Belum ada aspirasi masuk.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-flush h-100">
            <div class="card-header border-0 pt-6">
                <h2 class="card-title fw-bold">Agenda Mendatang</h2>
                <?php if (has_permission('event.view')): ?>
                    <a href="<?= site_url('admin/event') ?>" class="btn btn-sm btn-light-primary"><?= has_permission('event.manage') ? 'Kelola' : 'Lihat' ?></a>
                <?php endif; ?>
            </div>
            <div class="card-body pt-2">
                <?php foreach ($upcomingEvents as $event): ?>
                    <div class="d-flex align-items-start gap-3 py-3 border-bottom border-gray-200">
                        <div class="badge badge-light-primary p-3 text-center" style="min-width:58px">
                            <span class="d-block fs-4 fw-bold"><?= esc(date('d', strtotime($event['start_at']))) ?></span>
                            <span class="fs-8"><?= esc(strtoupper(date('M', strtotime($event['start_at'])))) ?></span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold text-gray-900"><?= esc($event['title']) ?></div>
                            <div class="text-muted fs-8"><?= esc($event['location']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if ($upcomingEvents === []): ?>
                    <p class="text-muted text-center py-8 mb-0">Belum ada event mendatang.</p>
            </div>
        </div>
    </div>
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
