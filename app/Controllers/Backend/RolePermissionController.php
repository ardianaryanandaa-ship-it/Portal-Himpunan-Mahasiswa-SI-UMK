<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Models\PeranModel;

class RolePermissionController extends BaseController
{
    public const PERMISSIONS = [
        'dashboard.view'    => 'Dashboard',
        'aspirasi.view'     => 'Lihat aspirasi',
        'aspirasi.manage'   => 'Kelola aspirasi',
        'faq.view'          => 'Lihat FAQ',
        'faq.manage'        => 'Kelola FAQ',
        'berita.view'       => 'Lihat berita',
        'berita.manage'     => 'Kelola berita',
        'galeri.view'       => 'Lihat galeri',
        'galeri.manage'     => 'Kelola galeri',
        'struktur.view'     => 'Lihat struktur organisasi',
        'struktur.manage'   => 'Kelola struktur dan anggota',
        'proker.view'       => 'Lihat program kerja',
        'proker.manage'     => 'Kelola program kerja',
        'event.view'        => 'Lihat event dan peserta',
        'event.manage'      => 'Kelola event dan peserta',
        'rekrutmen.view'    => 'Lihat rekrutmen',
        'rekrutmen.manage'  => 'Kelola rekrutmen',
        'rekrutmen.applications.print'  => 'Cetak seluruh data pelamar',
        'rekrutmen.applications.delete' => 'Hapus data pelamar',
    ];

    public function index()
    {
        $roles = model(PeranModel::class)
            ->whereIn('slug', ['admin', 'user'])
            ->orderBy('id', 'ASC')
            ->findAll();

        $assigned = [];
        $rows = db_connect()->table('role_permissions')->get()->getResultArray();
        foreach ($rows as $row) {
            $assigned[(int) $row['role_id']][$row['permission']] = true;
        }

        return view('backend/users/permissions', [
            'title'       => 'Role & Permission',
            'roles'       => $roles,
            'permissions' => self::PERMISSIONS,
            'assigned'    => $assigned,
        ]);
    }

    public function update()
    {
        $rolePermissions = (array) $this->request->getPost('permissions');
        $roles = model(PeranModel::class)
            ->whereIn('slug', ['admin', 'user'])
            ->findAll();
        $db = db_connect();
        $now = date('Y-m-d H:i:s');

        $db->transStart();
        foreach ($roles as $role) {
            $roleId = (int) $role['id'];
            $db->table('role_permissions')->where('role_id', $roleId)->delete();

            foreach ((array) ($rolePermissions[$roleId] ?? []) as $permission) {
                if (! is_string($permission) || ! array_key_exists($permission, self::PERMISSIONS)) {
                    continue;
                }

                $db->table('role_permissions')->insert([
                    'role_id'    => $roleId,
                    'permission' => $permission,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Permission tidak berhasil disimpan. Silakan coba lagi.');
        }

        return redirect()->back()->with('message', 'Permission setiap role berhasil diperbarui.');
    }
}
