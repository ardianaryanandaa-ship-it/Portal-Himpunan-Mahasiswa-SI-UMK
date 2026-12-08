<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRecruitmentApplicationPermissions extends Migration
{
    private const PERMISSIONS = [
        'rekrutmen.applications.print',
        'rekrutmen.applications.delete',
    ];

    public function up()
    {
        $roles = $this->db->table('roles')
            ->select('id, slug')
            ->whereIn('slug', ['admin', 'user'])
            ->get()
            ->getResultArray();
        $now = date('Y-m-d H:i:s');

        foreach ($roles as $role) {
            $roleId = (int) $role['id'];
            $assigned = array_column(
                $this->db->table('role_permissions')
                    ->select('permission')
                    ->where('role_id', $roleId)
                    ->get()
                    ->getResultArray(),
                'permission'
            );
            $permissionsToGrant = [];

            if (in_array('rekrutmen.view', $assigned, true) || in_array('rekrutmen.manage', $assigned, true)) {
                $permissionsToGrant[] = 'rekrutmen.applications.print';
            }
            if (in_array('rekrutmen.manage', $assigned, true)) {
                $permissionsToGrant[] = 'rekrutmen.applications.delete';
            }

            foreach ($permissionsToGrant as $permission) {
                if (in_array($permission, $assigned, true)) {
                    continue;
                }

                $this->db->table('role_permissions')->insert([
                    'role_id'    => $roleId,
                    'permission' => $permission,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down()
    {
        $this->db->table('role_permissions')
            ->whereIn('permission', self::PERMISSIONS)
            ->delete();
    }
}
