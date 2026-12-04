<!--begin::FAQ Section-->
<div class="py-10 py-lg-20 bg-light" id="faq">
    <!--begin::Container-->
    <div class="container">
        <!--begin::Heading-->
        <div class="text-center mb-12">
            <!--begin::Badge-->
            <span class="badge badge-light-primary fs-7 fw-bold mb-3 px-4 py-2 text-uppercase">
                Tanya Jawab Umum
            </span>
            <!--end::Badge-->

            <!--begin::Title-->
            <h2 class="fs-2hx text-gray-900 mb-5" data-kt-scroll-offset="{default: 100, lg: 150}">
                Pertanyaan yang Sering Diajukan (FAQ)
            </h2>
            <!--end::Title-->

            <!--begin::Description-->
            <div class="fs-5 text-muted fw-semibold max-w-700px mx-auto">
                Temukan jawaban atas berbagai pertanyaan umum seputar keanggotaan, kepengurusan, dan program kegiatan HIMA SI UMK.
            </div>
            <!--end::Description-->
        </div>
        <!--end::Heading-->

        <!--begin::Row Accordion-->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!--begin::Accordion-->
                <div class="accordion accordion-flush" id="kt_accordion_faq">
                    <?php if (! empty($faqs)): ?>
                        <?php foreach ($faqs as $faq): ?>
                            <div class="accordion-item mb-4 rounded-3 border border-gray-200 bg-white shadow-sm overflow-hidden">
                                <h2 class="accordion-header" id="faq_header_<?= esc((string) $faq['id']) ?>">
                                    <button class="accordion-button fs-5 fw-bold text-gray-800 collapsed py-5 px-6" type="button" data-bs-toggle="collapse" data-bs-target="#faq_body_<?= esc((string) $faq['id']) ?>" aria-expanded="false" aria-controls="faq_body_<?= esc((string) $faq['id']) ?>">
                                        <i class="ki-duotone ki-question-2 fs-3 text-primary me-3"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                        <?= esc($faq['question']) ?>
                                    </button>
                                </h2>
                                <div id="faq_body_<?= esc((string) $faq['id']) ?>" class="accordion-collapse collapse" aria-labelledby="faq_header_<?= esc((string) $faq['id']) ?>" data-bs-parent="#kt_accordion_faq">
                                    <div class="accordion-body text-gray-600 fs-6 pt-0 px-6 pb-6">
                                        <span class="badge badge-light-primary mb-3"><?= esc($faq['category']) ?></span>
                                        <div><?= nl2br(esc($faq['answer'])) ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center text-muted py-5 mb-0">Belum ada FAQ aktif.</p>
                    <?php endif; ?>
                </div>
                <!--end::Accordion-->

                <!--begin::Help Banner-->
                <div class="card bg-white border border-gray-200 rounded-4 p-8 mt-10 shadow-sm text-center">
                    <h4 class="fs-4 fw-bold text-gray-900 mb-2">Masih Memiliki Pertanyaan Lain?</h4>
                    <p class="text-muted fs-6 mb-5">Kirim pertanyaan Anda. Pengurus akan meninjau dan menambahkan jawabannya ke FAQ.</p>
                    <?php if ($message = session()->getFlashdata('faq_question_success')): ?>
                        <div class="alert alert-success mx-auto" role="status"><?= esc($message) ?></div>
                    <?php endif; ?>
                    <?php if ($message = session()->getFlashdata('faq_question_error')): ?>
                        <div class="alert alert-danger mx-auto" role="alert"><?= esc($message) ?></div>
                    <?php endif; ?>
                    <div class="d-flex flex-center flex-wrap gap-3">
                        <button type="button" class="btn btn-sm btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#faqQuestionModal">
                            <i class="ki-duotone ki-message-question fs-4 me-2"><span class="path1"></span><span class="path2"></span></i>
                            Kirim Pertanyaan FAQ
                        </button>
                    </div>
                </div>
                <!--end::Help Banner-->

                <?php $faqQuestionErrors = session()->getFlashdata('faq_question_errors') ?? []; ?>
                <div class="modal fade" id="faqQuestionModal" tabindex="-1" aria-labelledby="faqQuestionModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form id="faqQuestionForm" method="post" action="<?= site_url('faq/tanya') ?>">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h3 class="modal-title fs-5 fw-bold" id="faqQuestionModalLabel">Kirim Pertanyaan FAQ</h3>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="text-muted fs-7">Pertanyaan akan ditinjau pengurus. Setelah dijawab dan diterbitkan, pertanyaan akan tampil di bagian FAQ.</p>
                                    <?php if ($faqQuestionErrors !== []): ?>
                                        <div class="alert alert-danger" role="alert">
                                            <?php foreach ($faqQuestionErrors as $error): ?>
                                                <div><?= esc($error) ?></div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    <label for="faq-question-input" class="form-label fw-semibold required">Pertanyaan Anda</label>
                                    <textarea id="faq-question-input" name="question" class="form-control form-control-solid" rows="4" minlength="5" maxlength="255" required placeholder="Tuliskan pertanyaan Anda..."><?= esc(old('question')) ?></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Kirim Pertanyaan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php if ($faqQuestionErrors !== []): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            bootstrap.Modal.getOrCreateInstance(document.getElementById('faqQuestionModal')).show();
                        });
                    </script>
                <?php endif; ?>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const form = document.getElementById('faqQuestionForm');
                        if (!form) return;

                        form.addEventListener('submit', async function (event) {
                            event.preventDefault();

                            const submitButton = form.querySelector('button[type="submit"]');
                            const csrfField = form.querySelector('input[name="<?= csrf_token() ?>"]');
                            const originalButtonText = submitButton.textContent;
                            submitButton.disabled = true;
                            submitButton.textContent = 'Mengirim...';

                            try {
                                const response = await fetch(form.action, {
                                    method: 'POST',
                                    headers: {
                                        'X-Requested-With': 'XMLHttpRequest',
                                        'Accept': 'application/json'
                                    },
                                    body: new FormData(form),
                                    credentials: 'same-origin'
                                });
                                const result = await response.json();

                                if (result.csrfHash && csrfField) {
                                    csrfField.value = result.csrfHash;
                                }
                                if (!response.ok || !result.success) {
                                    throw new Error(result.message || 'Pertanyaan belum dapat dikirim.');
                                }

                                bootstrap.Modal.getOrCreateInstance(document.getElementById('faqQuestionModal')).hide();
                                form.reset();
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Pertanyaan Terkirim',
                                    text: result.message,
                                    confirmButtonText: 'OK'
                                });
                            } catch (error) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Pengiriman Gagal',
                                    text: error.message || 'Terjadi kesalahan. Silakan coba lagi.',
                                    confirmButtonText: 'Coba Lagi'
                                });
                            } finally {
                                submitButton.disabled = false;
                                submitButton.textContent = originalButtonText;
                            }
                        });
                    });
                </script>
            </div>
        </div>
        <!--end::Row Accordion-->
    </div>
    <!--end::Container-->
</div>
<!--end::FAQ Section-->

