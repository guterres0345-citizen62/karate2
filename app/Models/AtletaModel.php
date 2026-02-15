<?php
namespace App\Models;
use CodeIgniter\Model;

class AtletaModel extends Model
{
    protected $table            = 'atleta';   // ✅ sesuai nama tabel di DB
    protected $primaryKey       = 'id_atleta';
    protected $useAutoIncrement = true;

    protected $allowedFields    = [
        'naran_atleta',
        'sexu',
        'loron_moris',
        'kg_kilo',
        'no_telefone',
        'munisipiu',
        'id_dojo'
    ];

    // Ambil semua atleta dengan join dojo
    public function getAtleta()
    {
        return $this->select('atleta.*, dojo.naran_dojo')
                    ->join('dojo', 'dojo.id_dojo = atleta.id_dojo')
                    ->findAll();
    }

    // Ambil satu atleta dengan join dojo
    public function getAtletaById($id)
    {
        return $this->select('atleta.*, dojo.naran_dojo')
                    ->join('dojo', 'dojo.id_dojo = atleta.id_dojo')
                    ->where('atleta.id_atleta', $id)
                    ->first();
    }

    
}
