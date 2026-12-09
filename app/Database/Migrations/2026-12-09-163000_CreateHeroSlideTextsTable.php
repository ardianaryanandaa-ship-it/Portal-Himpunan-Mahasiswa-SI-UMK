<?php

namespace App\Database\Migrations;

use App\Models\HeroSlideModel;
use CodeIgniter\Database\Migration;

class CreateHeroSlideTextsTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('hero_slide_texts')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'constraint' => 20,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'slide_text' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'image_path' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'sort_order' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'default' => 0,
            ],
            'is_active' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'unsigned' => true,
                'default' => 1,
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
        $this->forge->addKey(['is_active', 'sort_order']);
        $this->forge->createTable('hero_slide_texts');

        $now = date('Y-m-d H:i:s');
        $slides = [];
        foreach (HeroSlideModel::DEFAULT_TEXTS as $index => $text) {
            $slides[] = [
                'slide_text' => $text,
                'sort_order' => $index + 1,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $this->db->table('hero_slide_texts')->insertBatch($slides);
    }

    public function down()
    {
        $this->forge->dropTable('hero_slide_texts', true);
    }
}
