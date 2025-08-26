<?php

namespace App\Models;

use CodeIgniter\Model;

class PrincipleModel extends Model
{
    protected $table            = 'principles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields    = [
        'title',
        'description',
        'icon',
    ];

    protected $useTimestamps = true;
}
