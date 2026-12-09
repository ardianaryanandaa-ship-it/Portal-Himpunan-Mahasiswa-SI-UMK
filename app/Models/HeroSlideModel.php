<?php

namespace App\Models;

use CodeIgniter\Model;

class HeroSlideModel extends Model
{
    public const DEFAULT_TEXTS = [
        'Masa Depan Teknologi',
        'Generasi yang Unggul',
        'Inovasi & Kreativitas',
        'Prestasi & Kolaborasi',
    ];

    protected $table = 'hero_slide_texts';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['slide_text', 'image_path', 'sort_order', 'is_active'];
    protected $useTimestamps = true;
}