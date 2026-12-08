<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveUnusedWorkProgramDetails extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('work_programs', ['target_audience', 'activities', 'outcomes']);
    }

    public function down()
    {
        $this->forge->addColumn('work_programs', [
            'target_audience' => ['type' => 'TEXT', 'null' => true],
            'activities'      => ['type' => 'TEXT', 'null' => true],
            'outcomes'        => ['type' => 'TEXT', 'null' => true],
        ]);
    }
}
