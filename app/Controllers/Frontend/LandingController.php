<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\HeroSlideModel;
use App\Models\HeroSliderSettingsModel;

class LandingController extends BaseController
{
    public function index(): string
    {
        $heroSlides = model(HeroSlideModel::class)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
        $heroTexts = array_values(array_filter(array_map(
            static fn (array $slide): string => trim((string) ($slide['slide_text'] ?? '')),
            $heroSlides
        )));
        if ($heroTexts === []) {
            $heroTexts = HeroSlideModel::DEFAULT_TEXTS;
        }

        $heroSettings = model(HeroSliderSettingsModel::class)->first();
        $heroImage = base_url(
            trim((string) ($heroSettings['image_path'] ?? '')) ?: 'gambar/foto-bersama-hima-si.jpeg'
        );

        $landingData = array_merge(
            [
                'title' => 'Beranda - Himpunan Mahasiswa Sistem Informasi',
                'isLanding' => true,
                'heroTexts' => $heroTexts,
                'heroImage' => $heroImage,
                'achievements' => [],
                'achievementCount' => 0,
            ],
            OrganizationController::landingData(),
            NewsController::landingData(),
            EventController::landingData(),
            WorkProgramController::landingData(),
            RecruitmentController::landingData(),
            AspirasiController::landingData(),
            FaqController::landingData(),
            GalleryController::landingData()
        );

        return view('frontend/landing/index', $landingData);
    }
}
