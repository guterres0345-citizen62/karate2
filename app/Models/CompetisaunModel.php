<?php

namespace App\Models;

use CodeIgniter\Model;

class CompetisaunModel extends Model
{
    protected $table      = 'competisaun';
    protected $primaryKey = 'id_competisaun';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'naran_competisaun',
        'loron_competisaun',
        'fatin_competisaun'
    ];
}
