<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHeroSliderSettingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'constraint' => 20,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'image_path' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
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
        $this->forge->createTable('hero_slider_settings', true);

        if ($this->db->table('hero_slider_settings')->countAllResults() > 0) {
            return;
        }

        $imagePath = null;
        if ($this->db->tableExists('hero_slides') && $this->db->fieldExists('image', 'hero_slides')) {
            $legacySlide = $this->db->table('hero_slides')
                ->select('image')
                ->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->get(1)
                ->getRowArray();
            $imagePath = trim((string) ($legacySlide['image'] ?? '')) ?: null;
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('hero_slider_settings')->insert([
            'image_path' => $imagePath,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('hero_slider_settings', true);
    }
}
