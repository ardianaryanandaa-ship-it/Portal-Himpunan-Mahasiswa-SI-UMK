<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\EventModel;

class EventController extends BaseController
{
    public static function landingData(): array
    {
        $events = model(EventModel::class)
            ->where('status', 'published')
            ->where('deleted_at', null)
            ->orderBy('start_at', 'ASC')
            ->findAll();

        return [
            'events' => $events,
            'hasEventRecords' => ! empty($events),
        ];
    }
}
