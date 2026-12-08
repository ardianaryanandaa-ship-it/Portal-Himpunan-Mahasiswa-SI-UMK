<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWorkProgramDetails extends Migration
{
    public function up()
    {
        $this->forge->addColumn('work_programs', [
            'objectives'      => ['type' => 'TEXT', 'null' => true],
            'target_audience' => ['type' => 'TEXT', 'null' => true],
            'activities'      => ['type' => 'TEXT', 'null' => true],
            'outcomes'        => ['type' => 'TEXT', 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('work_programs', ['objectives', 'target_audience', 'activities', 'outcomes']);
    }
}
