<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDivisionTypeToDivisions extends Migration
{
    public function up()
    {
        $this->forge->addColumn('divisions', [
            'division_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'department',
            ],
        ]);

        $this->db->table('divisions')
            ->set('division_type', 'bph')
            ->groupStart()
                ->like('name', 'BPH', 'after')
                ->orLike('name', 'Badan Pengurus Harian')
            ->groupEnd()
            ->update();
    }

    public function down()
    {
        $this->forge->dropColumn('divisions', 'division_type');
    }
}
