<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWhatsAppNumberToUsers extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('users') || $this->db->fieldExists('whatsapp_number', 'users')) {
            return;
        }

        $this->forge->addColumn('users', [
            'whatsapp_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 15,
                'null'       => true,
                'after'      => 'email',
            ],
        ]);
    }

    public function down()
    {
        if ($this->db->tableExists('users') && $this->db->fieldExists('whatsapp_number', 'users')) {
            $this->forge->dropColumn('users', 'whatsapp_number');
        }
    }
}
