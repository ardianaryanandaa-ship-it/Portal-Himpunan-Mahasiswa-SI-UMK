<!--begin::Header-->
<?php
$currentUri = trim(uri_string(), '/');
$isLanding = $currentUri === '' || $currentUri === 'landing';
$sectionLink = static fn (string $section): string => $isLanding ? '#' . $section : site_url('/#' . $section);
?>
					<div class="landing-header-spacer">
						<div class="landing-header" data-kt-sticky="true" data-kt-sticky-name="landing-header" data-kt-sticky-offset="{default: '200px', lg: '300px'}">
						<!--begin::Container-->
						<div class="container">
							<!--begin::Wrapper-->
							<div class="d-flex align-items-center justify-content-between landing-header-inner">
								<!--begin::Logo-->
								<div class="d-flex align-items-center landing-brand-group">
									<!--begin::Mobile menu toggle-->
									<button type="button" class="btn btn-icon btn-active-color-primary me-3 d-flex d-xl-none" id="kt_landing_menu_toggle" aria-label="Toggle navigation">
										<i class="ki-duotone ki-abstract-14 fs-2hx">
											<span class="path1"></span>
											<span class="path2"></span>
										</i>
									</button>
									<!--end::Mobile menu toggle-->
									<!--begin::Logo image-->
									<a href="<?= base_url() ?>" class="hima-brand text-decoration-none">
										<span class="hima-brand-logo">
											<img src="<?= base_url('gambar/images-removebg-preview.png') ?>" alt="Logo HIMA SI" />
										</span>
										<span class="hima-brand-copy">
											<strong>Himpunan Mahasiswa SI</strong>
											<small>Universitas Muria Kudus</small>
										</span>
									</a>
									<!--end::Logo image-->
								</div>
								<!--end::Logo-->
								<!--begin::Menu wrapper-->
								<div class="d-xl-block landing-nav-wrapper" id="kt_header_nav_wrapper">
									<div class="d-xl-block p-5 p-xl-0" data-kt-drawer="true" data-kt-drawer-name="landing-menu" data-kt-drawer-activate="{default: true, xl: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="280px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_landing_menu_toggle" data-kt-swapper="true" data-kt-swapper-mode="prepend" data-kt-swapper-parent="{default: '#kt_body', xl: '#kt_header_nav_wrapper'}">
										<!--begin::Menu-->
										<div class="menu menu-column flex-nowrap menu-rounded menu-xl-row menu-title-gray-600 menu-state-title-primary nav nav-flush fs-6 fw-semibold" id="kt_landing_menu">
											<!--begin::Menu item-->
											<div class="menu-item">
												<a class="menu-link nav-link py-3 px-2" href="<?= esc($sectionLink('kt_body'), 'attr') ?>" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Beranda</a>
											</div>
											<!--end::Menu item-->
											<!--begin::Menu item-->
											<div class="menu-item">
												<a class="menu-link nav-link py-3 px-2" href="<?= esc($sectionLink('about'), 'attr') ?>" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Tentang</a>
											</div>
											<!--end::Menu item-->
											<!--begin::Menu item-->
											<div class="menu-item">
												<a class="menu-link nav-link py-3 px-2" href="<?= esc($sectionLink('vision-mission'), 'attr') ?>" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Visi&amp;Misi</a>
											</div>
											<!--end::Menu item-->
											<!--begin::Menu item-->
											<div class="menu-item">
												<a class="menu-link nav-link py-3 px-2" href="<?= esc($sectionLink('team'), 'attr') ?>" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Pengurus</a>
											</div>
											<!--end::Menu item-->
											<!--begin::Menu item-->
											<div class="menu-item">
												<a class="menu-link nav-link py-3 px-2" href="<?= esc($sectionLink('programs'), 'attr') ?>" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Program</a>
											</div>
											<!--end::Menu item-->
											<!--begin::Menu item-->
											<div class="menu-item">
												<a class="menu-link nav-link py-3 px-2" href="<?= esc($sectionLink('events'), 'attr') ?>" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Kegiatan</a>
											</div>
											<!--end::Menu item-->
											<!--begin::Menu item-->
											<div class="menu-item">
												<a class="menu-link nav-link py-3 px-2" href="<?= esc($sectionLink('portfolio'), 'attr') ?>" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Galeri</a>
											</div>
											<!--end::Menu item-->
											<!--begin::Menu item-->
											<div class="menu-item">
												<a class="menu-link nav-link py-3 px-2" href="<?= esc($sectionLink('news'), 'attr') ?>" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">Berita</a>
											</div>
											<!--end::Menu item-->
											<!--begin::Menu item-->
											<div class="menu-item">
												<a class="menu-link nav-link py-3 px-2" href="<?= esc($sectionLink('faq'), 'attr') ?>" data-kt-scroll-toggle="true" data-kt-drawer-dismiss="true">FAQ</a>
											</div>
											<!--end::Menu item-->
										</div>
										<!--end::Menu-->
									</div>
								</div>
								<!--end::Menu wrapper-->
								<!--begin::Toolbar-->
								<div class="landing-header-actions ms-1">
									<a href="<?= esc($sectionLink('aspirations'), 'attr') ?>" class="btn btn-primary" data-kt-scroll-toggle="true">Aspirasi</a>
								</div>
								<!--end::Toolbar-->
							</div>
							<!--end::Wrapper-->
						</div>
						<!--end::Container-->
					</div>
					</div>
					<!--end::Header-->