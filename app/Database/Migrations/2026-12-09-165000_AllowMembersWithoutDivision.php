<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class AllowMembersWithoutDivision extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('members', [
            'division_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        if ($this->db->table('members')->where('division_id', null)->countAllResults() > 0) {
            throw new RuntimeException('Pindahkan data pengurus inti ke divisi sebelum mengembalikan kolom division_id menjadi wajib.');
        }

        $this->forge->modifyColumn('members', [
            'division_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
            ],
        ]);
    }
}
