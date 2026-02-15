<?php

namespace App\Models;

use CodeIgniter\Model;

class TreinadorModel extends Model
{
    protected $table            = 'treinador';   // ✅ sesuai nama tabel
    protected $primaryKey       = 'id_treinador';
    protected $useAutoIncrement = true;

    protected $allowedFields    = [
        'naran_treinador',
        'sexu',
        'loron_moris',
        'kg_kilo',
        'no_telefone',
        'munisipiu',
        'id_dojo'
    ];

    // Ambil semua treinador dengan join dojo
    public function getTreinador()
    {
        return $this->select('treinador.*, dojo.naran_dojo')
                    ->join('dojo', 'dojo.id_dojo = treinador.id_dojo')
                    ->findAll();
    }

    // Ambil satu treinador dengan join dojo
    public function getTreinadorById($id)
    {
        return $this->select('treinador.*, dojo.naran_dojo')
                    ->join('dojo', 'dojo.id_dojo = treinador.id_dojo')
                    ->where('treinador.id_treinador', $id)
                    ->first();
    }
}
