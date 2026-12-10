<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\WorkProgramModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class WorkProgramController extends BaseController
{
    private const STATUS_LABELS = [
        'planned' => 'Direncanakan',
        'ongoing' => 'Sedang berjalan',
        'done'    => 'Selesai',
    ];

    public static function landingData(): array
    {
        $workPrograms = model(WorkProgramModel::class)
            ->withDivision()
            ->orderBy('work_programs.target_date', 'ASC')
            ->orderBy('work_programs.id', 'ASC')
            ->findAll();

        return [
            'workPrograms' => $workPrograms,
            'hasProgramRecords' => ! empty($workPrograms),
        ];
    }

    public function show(int $id)
    {
        $program = model(WorkProgramModel::class)
            ->withDivision()
            ->find($id);

        if ($program === null) {
            throw new PageNotFoundException('Program kerja tidak ditemukan.');
        }

        return view('frontend/program/show', [
            'title'        => $program['title'] . ' - Program Kerja HIMA SI',
            'program'      => $program,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }
}
