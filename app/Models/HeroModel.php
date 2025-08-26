<?php

namespace App\Models;

use CodeIgniter\Model;

class HeroModel extends Model
{
    protected $table            = 'hero_sections';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true; // <<< harus true
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'title',
        'subtitle',
        'button_text',   // jangan lupa tambahkan field ini
        'button_link',   // tambahkan juga
        'image',
    ];

    protected $useTimestamps = true;
}
