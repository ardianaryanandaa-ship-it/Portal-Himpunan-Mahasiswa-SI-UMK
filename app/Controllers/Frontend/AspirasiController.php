<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\AspirasiModel;

class AspirasiController extends BaseController
{
    public static function landingData(): array
    {
        $publishedAspirations = model(AspirasiModel::class)
            ->where('is_published', 1)
            ->where('deleted_at', null)
            ->orderBy('published_at', 'DESC')
            ->findAll(3);

        return ['publishedAspirations' => $publishedAspirations];
    }
}
