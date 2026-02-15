<?php

namespace App\Models;

use CodeIgniter\Model;

class EzameKyuModel extends Model
{
    protected $table            = 'ezame_kyu';
    protected $primaryKey       = 'id_ezame';
    protected $useAutoIncrement = true;

    protected $allowedFields    = [
        'id_atleta',
        'nivel_kyu',
        'loron_troka',
        'id_treinador'
    ];

    // Ambil semua ezame dengan join treinador dan atleta
    public function getEzame()
    {
        return $this->select('ezame_kyu.*, treinador.naran_treinador, atleta.naran_atleta')
                    ->join('treinador', 'treinador.id_treinador = ezame_kyu.id_treinador')
                    ->join('atleta', 'atleta.id_atleta = ezame_kyu.id_atleta')
                    ->findAll();
    }

    // Ambil satu ezame dengan join treinador dan atleta
    public function getEzameById($id)
    {
        return $this->select('ezame_kyu.*, treinador.naran_treinador, atleta.naran_atleta')
                    ->join('treinador', 'treinador.id_treinador = ezame_kyu.id_treinador')
                    ->join('atleta', 'atleta.id_atleta = ezame_kyu.id_atleta')
                    ->where('ezame_kyu.id_ezame', $id)
                    ->first();
    }
}
