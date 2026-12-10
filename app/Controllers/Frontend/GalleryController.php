<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\GalleryModel;

class GalleryController extends BaseController
{
    public function index(): string
    {
        $model = model(GalleryModel::class)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('event_date', 'DESC');

        return view('frontend/gallery/archive', [
            'title' => 'Galeri Dokumentasi - HIMA SI UMK',
            'galleries' => $model->paginate(12, 'galeri'),
            'pager' => $model->pager,
        ]);
    }

    public static function landingData(): array
    {
        $galleryCount = model(GalleryModel::class)
            ->where('is_active', 1)
            ->countAllResults();
        $galleries = model(GalleryModel::class)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('event_date', 'DESC')
            ->findAll(4);

        return [
            'galleries' => $galleries,
            'galleryCount' => $galleryCount,
            'hasMoreGalleries' => $galleryCount > count($galleries),
            'hasGalleryRecords' => $galleryCount > 0,
            'galleryItems' => [],
        ];
    }
}
