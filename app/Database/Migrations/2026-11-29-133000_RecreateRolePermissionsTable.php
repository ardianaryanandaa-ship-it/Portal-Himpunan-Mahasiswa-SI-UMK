<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RecreateRolePermissionsTable extends Migration
{
    private const MODULE_PERMISSIONS = [
        'aspirasi.view', 'aspirasi.manage',
        'berita.view', 'berita.manage',
        'galeri.view', 'galeri.manage',
        'struktur.view', 'struktur.manage',
        'proker.view', 'proker.manage',
        'event.view', 'event.manage',
        'rekrutmen.view', 'rekrutmen.manage',
        'dashboard.view',
    ];

    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'role_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'permission' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['role_id', 'permission']);
        $this->forge->addKey('role_id');
        $this->forge->createTable('role_permissions', true);

        $admin = $this->db->table('roles')->where('slug', 'admin')->get()->getRowArray();
        if ($admin === null) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        foreach (self::MODULE_PERMISSIONS as $permission) {
            $this->db->table('role_permissions')->insert([
                'role_id'    => (int) $admin['id'],
                'permission' => $permission,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('role_permissions', true);
    }
}
