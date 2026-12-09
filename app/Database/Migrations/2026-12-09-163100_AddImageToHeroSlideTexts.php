<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImageToHeroSlideTexts extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('image_path', 'hero_slide_texts')) {
            $this->forge->addColumn('hero_slide_texts', [
                'image_path' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
            ], 'slide_text');
        }

        if (! $this->db->tableExists('hero_slides') || ! $this->db->fieldExists('image', 'hero_slides')) {
            return;
        }

        $legacySlides = $this->db->table('hero_slides')
            ->select('image, sort_order')
            ->where('image !=', '')
            ->get()
            ->getResultArray();

        foreach ($legacySlides as $legacySlide) {
            $imagePath = trim((string) ($legacySlide['image'] ?? ''));
            if ($imagePath === '') {
                continue;
            }

            $this->db->table('hero_slide_texts')
                ->where('sort_order', (int) $legacySlide['sort_order'])
                ->groupStart()
                    ->where('image_path', null)
                    ->orWhere('image_path', '')
                ->groupEnd()
                ->update(['image_path' => $imagePath]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('image_path', 'hero_slide_texts')) {
            $this->forge->dropColumn('hero_slide_texts', 'image_path');
        }
    }
}
