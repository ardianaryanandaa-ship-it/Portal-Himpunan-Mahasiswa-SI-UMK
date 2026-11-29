<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SimplifyRoles extends Migration
{
    public function up()
    {
        $db = $this->db;
        $now = date('Y-m-d H:i:s');
        $roles = $db->table('roles');

        $admin = $roles->where('slug', 'admin')->get()->getRowArray();
        if ($admin === null) {
            $db->table('roles')->insert([
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Mengelola seluruh fitur backend kecuali pengguna dan permission',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $user = $roles->where('slug', 'user')->get()->getRowArray();
        if ($user === null) {
            $db->table('roles')->insert([
                'name' => 'User',
                'slug' => 'user',
                'description' => 'Dapat login dan mengakses fitur profil',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $admin = $db->table('roles')->where('slug', 'admin')->get()->getRowArray();
        $adminId = (int) $admin['id'];

        $oldRoleIds = $db->table('roles')
            ->select('id')
            ->whereIn('slug', ['pengurus-inti', 'kominfo', 'panitia'])
            ->get()
            ->getResultArray();
        foreach ($oldRoleIds as $oldRole) {
            $db->table('users')->where('role_id', (int) $oldRole['id'])->update([
                'role_id' => $adminId,
                'updated_at' => $now,
            ]);
            $db->table('roles')->where('id', (int) $oldRole['id'])->delete();
        }

        if ($db->tableExists('role_permissions')) {
            $db->table('role_permissions')->truncate();
            $this->forge->dropTable('role_permissions', true);
        }
    }

    public function down()
    {
        // Intentionally no reverse role conversion.
    }
}
