<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\DivisionModel;
use App\Models\MemberModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrganizationController extends BaseController
{
    public static function landingData(): array
    {
        $organizationMembers = model(MemberModel::class)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
        $organizationDivisions = model(DivisionModel::class)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return [
            'departmentMembers' => $organizationMembers,
            'organizationDivisions' => $organizationDivisions,
        ];
    }

    public function division(int $id): string
    {
        $division = model(DivisionModel::class)->find($id);
        if ($division === null) {
            throw new PageNotFoundException('Departemen tidak ditemukan.');
        }

        $members = model(MemberModel::class)
            ->where('division_id', $id)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('frontend/organization/division', [
            'title' => $division['name'] . ' - Himpunan Mahasiswa Sistem Informasi',
            'division' => $division,
            'members' => $members,
        ]);
    }
}
