<?php

namespace App\Models;

use CodeIgniter\Model;

class SectionHeaderModel extends Model
{
    protected $table            = 'section_headers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields    = [
        'section',
        'title',
        'description',
    ];

    protected $useTimestamps = true;
}
