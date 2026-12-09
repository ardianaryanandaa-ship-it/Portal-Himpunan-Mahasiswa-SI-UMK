<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPosterImageToDivisions extends Migration
{
    public function up()
    {
        $this->forge->addColumn('divisions', [
            'poster_image' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'description',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('divisions', 'poster_image');
    }
}
