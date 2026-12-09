<?php

namespace App\Models;

use CodeIgniter\Model;

class BphPosterSettingsModel extends Model
{
    protected $table = 'bph_poster_settings';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['image_path'];
    protected $useTimestamps = true;
}
