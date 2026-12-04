<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFaqsTable extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('faqs')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'question' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'answer' => [
                    'type' => 'TEXT',
                ],
                'category' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'default'    => 'Umum',
                ],
                'status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'published',
                ],
                'sort_order' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'default'    => 0,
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
            $this->forge->addKey(['status', 'sort_order']);
            $this->forge->createTable('faqs');
        }

        if ($this->db->tableExists('roles') && $this->db->tableExists('role_permissions')) {
            $admin = $this->db->table('roles')->where('slug', 'admin')->get()->getRowArray();
            if ($admin !== null) {
                foreach (['faq.view', 'faq.manage'] as $permission) {
                    $exists = $this->db->table('role_permissions')
                        ->where('role_id', (int) $admin['id'])
                        ->where('permission', $permission)
                        ->countAllResults();

                    if ($exists === 0) {
                        $this->db->table('role_permissions')->insert([
                            'role_id'    => (int) $admin['id'],
                            'permission' => $permission,
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]);
                    }
                }
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('roles') && $this->db->tableExists('role_permissions')) {
            $admin = $this->db->table('roles')->where('slug', 'admin')->get()->getRowArray();
            if ($admin !== null) {
                $this->db->table('role_permissions')
                    ->where('role_id', (int) $admin['id'])
                    ->whereIn('permission', ['faq.view', 'faq.manage'])
                    ->delete();
            }
        }

        $this->forge->dropTable('faqs', true);
    }
}