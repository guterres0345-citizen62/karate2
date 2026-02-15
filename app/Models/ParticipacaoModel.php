<?php

namespace App\Models;

use CodeIgniter\Model;

class ParticipacaoModel extends Model
{
    protected $table            = 'participacao';
    protected $primaryKey       = 'id_partisipasaun';
    protected $useAutoIncrement = true;

    protected $allowedFields    = [
        'id_atleta',
        'id_competisaun',
        'id_treinador',
        'posisaun',
        'resultado'
    ];

    // Ambil semua data partisipasaun dengan join ke 3 tabel
    public function getParticipacao()
    {
        return $this->select('participacao.*, atleta.naran_atleta, treinador.naran_treinador, competisaun.naran_competisaun')
                    ->join('atleta', 'atleta.id_atleta = participacao.id_atleta')
                    ->join('treinador', 'treinador.id_treinador = participacao.id_treinador')
                    ->join('competisaun', 'competisaun.id_competisaun = participacao.id_competisaun')
                    ->findAll();
    }

    // Ambil satu data partisipasaun dengan join ke 3 tabel
    public function getParticipacaoById($id)
    {
        return $this->select('participacao.*, atleta.naran_atleta, treinador.naran_treinador, competisaun.naran_competisaun')
                    ->join('atleta', 'atleta.id_atleta = participacao.id_atleta')
                    ->join('treinador', 'treinador.id_treinador = participacao.id_treinador')
                    ->join('competisaun', 'competisaun.id_competisaun = participacao.id_competisaun')
                    ->where('participacao.id_partisipasaun', $id)
                    ->first();
    }
}
