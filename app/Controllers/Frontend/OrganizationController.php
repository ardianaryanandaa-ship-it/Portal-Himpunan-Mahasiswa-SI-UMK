<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\DivisionModel;
use App\Models\HeroSliderSettingsModel;
use App\Models\MemberModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class OrganizationController extends BaseController
{
    public function bph(): string
    {
        $members = model(MemberModel::class)
            ->where('division_id', null)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
        $heroSettings = model(HeroSliderSettingsModel::class)->first();
        $heroImage = base_url(
            trim((string) ($heroSettings['image_path'] ?? '')) ?: 'gambar/foto-bersama-hima-si.jpeg'
        );

        return view('frontend/organization/bph', [
            'title' => 'Badan Pengurus Harian - Himpunan Mahasiswa Sistem Informasi',
            'members' => $members,
            'heroImage' => $heroImage,
        ]);
    }

    public function division(int $id): string
    {
        $division = model(DivisionModel::class)->find($id);
        if ($division === null || ($division['division_type'] ?? 'department') === 'bph') {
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
