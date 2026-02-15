<?php

namespace App\Models;

use CodeIgniter\Model;

class AtletalupModel extends Model
{
    protected $table            = 'tbl_atleta';
    protected $primaryKey       = 'id_atleta';
    protected $useAutoIncrement = true;

    protected $allowedFields    = [
        'naran_atleta',
        'sexu',
        'loron_moris',
        'fatin_moris',
        'tinan_hahu',
        'munisipiu',
        'kyu',
        'foto'
    ];
}
