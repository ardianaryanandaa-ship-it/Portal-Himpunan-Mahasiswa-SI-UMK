<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKtmToRecruitmentApplications extends Migration
{
    public function up()
    {
        $this->forge->addColumn('recruitment_applications', [
            'ktm' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('recruitment_applications', 'ktm');
    }
}
