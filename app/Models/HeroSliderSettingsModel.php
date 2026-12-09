<?php

namespace App\Models;

use CodeIgniter\Model;

class HeroSliderSettingsModel extends Model
{
    protected $table = 'hero_slider_settings';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['image_path'];
    protected $useTimestamps = true;
}
