<!--begin::Footer Section-->
<?php $organization = config('Organization'); ?>
<div class="mb-0">
	<!--begin::Curve top-->
	<div class="landing-curve landing-dark-color">
		<svg viewBox="15 -1 1470 48" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M1 48C4.93573 47.6644 8.85984 47.3311 12.7725 47H1489.16C1493.1 47.3311 1497.04 47.6644 1501 48V47H1489.16C914.668 -1.34764 587.282 -1.61174 12.7725 47H1V48Z" fill="currentColor"></path>
		</svg>
	</div>
	<!--end::Curve top-->

	<!--begin::Wrapper-->
	<div class="landing-dark-bg pt-20">
		<!--begin::Container-->
		<div class="container">
			<!--begin::Row-->
			<div class="row py-10 py-lg-20">
				<!--begin::Col Info-->
				<div class="col-lg-6 pe-lg-16 mb-10 mb-lg-0">
					<!--begin::Block Sekretariat-->
					<div class="rounded landing-dark-border p-8 mb-8">
						<h3 class="text-white fw-bold mb-3">Basecamp Himpunan Mahasiswa SI UMK</h3>
						<p class="fw-normal fs-5 text-gray-500 mb-4">
							Gedung I Lantai 1, Kampus UMK Gondangmanis, PO BOX 53 Bae, Kudus, Jawa Tengah 59327
						</p>
						<div class="d-flex align-items-center text-gray-400 fs-6">
							<i class="ki-duotone ki-sms fs-4 text-primary me-2"><span class="path1"></span><span class="path2"></span></i>
							Email Resmi: <a href="mailto:<?= esc($organization->email, 'attr') ?>" class="text-white text-hover-primary ms-2 fw-semibold"><?= esc($organization->email) ?></a>
						</div>
					</div>
					<!--end::Block Sekretariat-->

					<!--begin::Block Kerjasama-->
					<div class="rounded landing-dark-border p-8">
						<h3 class="text-white fw-bold mb-3">Kolaborasi &amp; Kemitraan</h3>
						<p class="fw-normal fs-5 text-gray-500 mb-4">
							Terbuka untuk kolaborasi event IT, workshop bersama, publikasi media partner, dan program sponsorship industri.
						</p>
					</div>
					<!--end::Block Kerjasama-->
				</div>
				<!--end::Col Info-->

				<!--begin::Col Links-->
				<div class="col-lg-6 ps-lg-16">
					<!--begin::Navs-->
					<div class="d-flex justify-content-between flex-wrap gap-8">
						<!--begin::Links Menu-->
						<div class="d-flex fw-semibold flex-column">
							<h4 class="fw-bold text-gray-400 mb-6 text-uppercase fs-6">Tautan Halaman</h4>
							<a href="#kt_body" class="text-white opacity-50 text-hover-primary fs-6 mb-4" data-kt-scroll-toggle="true">Beranda</a>
							<a href="#about" class="text-white opacity-50 text-hover-primary fs-6 mb-4" data-kt-scroll-toggle="true">Tentang HIMA SI</a>
							<a href="#vision-mission" class="text-white opacity-50 text-hover-primary fs-6 mb-4" data-kt-scroll-toggle="true">Visi &amp; Misi</a>
							<a href="#team" class="text-white opacity-50 text-hover-primary fs-6 mb-4" data-kt-scroll-toggle="true">Struktur Pengurus</a>
							<a href="#programs" class="text-white opacity-50 text-hover-primary fs-6 mb-4" data-kt-scroll-toggle="true">Program Kerja</a>
						</div>
						<!--end::Links Menu-->

						<!--begin::Links Program & Layanan-->
						<div class="d-flex fw-semibold flex-column">
							<h4 class="fw-bold text-gray-400 mb-6 text-uppercase fs-6">Informasi &amp; Agenda</h4>
							<a href="#events" class="text-white opacity-50 text-hover-primary fs-6 mb-4" data-kt-scroll-toggle="true">Agenda Kegiatan</a>
							<a href="#portfolio" class="text-white opacity-50 text-hover-primary fs-6 mb-4" data-kt-scroll-toggle="true">Galeri Aktivitas</a>
							<a href="#news" class="text-white opacity-50 text-hover-primary fs-6 mb-4" data-kt-scroll-toggle="true">Berita Terkini</a>
							<a href="#aspirations" class="text-white opacity-50 text-hover-primary fs-6 mb-4" data-kt-scroll-toggle="true">Kotak Aspirasi</a>
							<a href="#faq" class="text-white opacity-50 text-hover-primary fs-6 mb-4" data-kt-scroll-toggle="true">FAQ Mahasiswa</a>
						</div>
						<!--end::Links Program & Layanan-->

						<!--begin::Links Medsos-->
						<div class="d-flex fw-semibold flex-column">
							<h4 class="fw-bold text-gray-400 mb-6 text-uppercase fs-6">Media Sosial</h4>
							<a href="https://www.instagram.com/himaprosi_umk/" target="_blank" class="text-white opacity-50 text-hover-primary fs-6 mb-4 d-flex align-items-center">
								<img src="<?= base_url('assets/media/svg/brand-logos/instagram-2-1.svg') ?>" class="h-15px me-2" alt="" />
								himaprosi_umk
							</a>
							<a href="https://www.instagram.com/insys.fest/" target="_blank" class="text-white opacity-50 text-hover-primary fs-6 mb-4 d-flex align-items-center">
								<img src="<?= base_url('assets/media/svg/brand-logos/instagram-2-1.svg') ?>" class="h-15px me-2" alt="" />
								Insys Fest
							</a>
							<a href="https://www.youtube.com/@himaprosiumk7753" target="_blank" rel="noopener noreferrer" class="text-white opacity-50 text-hover-primary fs-6 mb-4 d-flex align-items-center">
								<i class="ki-duotone ki-youtube fs-4 me-2" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
								HIMAPRO SI UMK
							</a>
							<a href="<?= esc($organization->tiktok, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="text-white opacity-50 text-hover-primary fs-6 mb-4 d-flex align-items-center">
								<i class="ki-duotone ki-tiktok fs-4 me-2" aria-hidden="true"><span class="path1"></span><span class="path2"></span></i>
								himaprosi.umk
							</a>
						</div>
						<!--end::Links Medsos-->
					</div>
					<!--end::Navs-->
				</div>
				<!--end::Col Links-->
			</div>
			<!--end::Row-->
		</div>
		<!--end::Container-->

		<!--begin::Separator-->
		<div class="landing-dark-separator"></div>
		<!--end::Separator-->

		<!--begin::Container Copyright-->
		<div class="container">
			<div class="d-flex flex-column flex-md-row flex-stack py-7 py-lg-10">
				<!--begin::Copyright-->
				<div class="d-flex align-items-center order-2 order-md-1">
					<a href="<?= base_url() ?>">
						<span class="hima-brand-logo hima-brand-logo--footer">
							<img src="<?= base_url('gambar/images-removebg-preview.png') ?>" alt="Logo HIMA SI" />
						</span>
					</a>
					<span class="mx-5 fs-6 fw-semibold text-gray-500 pt-1">
						&copy; <?= date('Y') ?> HIMA SI Universitas Muria Kudus. All rights reserved.
					</span>
				</div>
				<!--end::Copyright-->

				<!--begin::Menu-->
				<ul class="menu menu-gray-500 menu-hover-primary fw-semibold fs-6 order-1 mb-5 mb-md-0">
					<li class="menu-item">
						<a href="https://umk.ac.id" target="_blank" class="menu-link px-2">Portal UMK</a>
					</li>
					<li class="menu-item mx-4">
						<a href="#about" class="menu-link px-2" data-kt-scroll-toggle="true">Tentang</a>
					</li>
					<li class="menu-item">
						<a href="#faq" class="menu-link px-2" data-kt-scroll-toggle="true">FAQ</a>
					</li>
				</ul>
				<!--end::Menu-->
			</div>
		</div>
		<!--end::Container Copyright-->
	</div>
	<!--end::Wrapper-->
</div>
<!--end::Footer Section-->

<!--begin::Scrolltop-->
<div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
	<i class="ki-duotone ki-arrow-up">
		<span class="path1"></span>
		<span class="path2"></span>
	</i>
</div>
<!--end::Scrolltop-->

</div>
<!--end::Root-->
<!--end::Main-->

<!--begin::Javascript-->
<script>var hostUrl = "<?= base_url('assets/') ?>";</script>
<!--begin::Global Javascript Bundle(mandatory for all pages)-->
<script src="<?= base_url('assets/plugins/global/plugins.bundle.js') ?>"></script>
<script src="<?= base_url('assets/js/scripts.bundle.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Popup frontend menampilkan hasil sukses atau error pengiriman aspirasi. -->
<?php if ($message = session()->getFlashdata('aspiration_success')): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'success',
        title: 'Aspirasi Terkirim',
        text: <?= json_encode($message, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        confirmButtonText: 'OK'
    });
});
</script>
<?php endif; ?>
<?php if ($errors = session()->getFlashdata('aspiration_errors')): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'error',
        title: 'Data Belum Lengkap',
        html: <?= json_encode('<ul class="text-start mb-0"><li>' . implode('</li><li>', array_map('esc', $errors)) . '</li></ul>', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        confirmButtonText: 'Periksa Kembali'
    });
});
</script>
<?php endif; ?>
<?php if ($message = session()->getFlashdata('aspiration_error')): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'error',
        title: 'Pengiriman Gagal',
        text: <?= json_encode($message, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        confirmButtonText: 'Coba Lagi'
    });
});
</script>
<?php endif; ?>
<!--end::Global Javascript Bundle-->
<!--begin::Vendors Javascript(used for this page only)-->
<script src="<?= base_url('assets/plugins/custom/fslightbox/fslightbox.bundle.js') ?>"></script>
<script src="<?= base_url('assets/plugins/custom/typedjs/typedjs.bundle.js') ?>"></script>
<!--end::Vendors Javascript-->
<!--begin::Custom Javascript(used for this page only)-->
<script src="<?= base_url('assets/js/custom/landing.js') ?>?v=20261123"></script>
<script src="<?= base_url('assets/js/custom/pages/pricing/general.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const aspirationForm = document.querySelector('#form-aspirasi');
    if (!aspirationForm) return;

    const anonymousCheckbox = aspirationForm.querySelector('#is-anonymous');
    const identityFields = ['name', 'nim', 'email', 'phone']
        .map(function (fieldName) { return aspirationForm.querySelector('[name="' + fieldName + '"]'); })
        .filter(Boolean);

    function syncAnonymousFields() {
        const anonymous = anonymousCheckbox && anonymousCheckbox.checked;
        identityFields.forEach(function (field) {
            field.disabled = Boolean(anonymous);
            if (anonymous) field.value = '';
        });
    }

    if (anonymousCheckbox) anonymousCheckbox.addEventListener('change', syncAnonymousFields);
    syncAnonymousFields();

    aspirationForm.addEventListener('submit', function (event) {
        const subject = aspirationForm.querySelector('[name="subject"]');
        const message = aspirationForm.querySelector('[name="message"]');
        const subjectValid = subject.value.trim().length >= 5;
        const messageValid = message.value.trim().length >= 10;

        subject.setCustomValidity(subjectValid ? '' : 'Judul aspirasi minimal 5 karakter.');
        message.setCustomValidity(messageValid ? '' : 'Pesan aspirasi minimal 10 karakter.');

        if (!aspirationForm.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            aspirationForm.classList.add('was-validated');
            return;
        }

        const button = aspirationForm.querySelector('[type="submit"]');
        if (!button) return;
        button.disabled = true;
        button.innerHTML = 'Mengirim...';
    });
});
</script>
<!--end::Custom Javascript-->
<!--end::Javascript-->
</body>
<!--end::Body-->
</html>
