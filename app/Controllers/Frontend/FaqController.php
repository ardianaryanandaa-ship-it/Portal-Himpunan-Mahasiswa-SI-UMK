<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\FaqModel;

class FaqController extends BaseController
{
    public static function landingData(): array
    {
        $faqs = model(FaqModel::class)
            ->where('status', 'published')
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return [
            'faqs' => $faqs,
            'hasFaqRecords' => ! empty($faqs),
        ];
    }
}
