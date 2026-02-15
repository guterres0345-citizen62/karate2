<?php

namespace App\Models;

use CodeIgniter\Model;

class DojoModel extends Model
{
    protected $table      = 'dojo';
    protected $primaryKey = 'id_dojo';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'naran_dojo',
        'fatin_dojo',
        'naran_treinador'
    ];
}
