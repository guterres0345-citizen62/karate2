<?php
namespace App\Controllers;

use App\Models\AtletaModel;
use App\Models\DojoModel;
use App\Models\TreinadorModel;
use App\Models\CompetisaunModel;
use App\Models\ParticipacaoModel;
use App\Models\EzameKyuModel;
use App\Models\AtletalupModel;

class UserController extends BaseController
{
    // Atleta
    public function atletaIndex()
    {
        $model = new AtletaModel();
        $data['atleta'] = $model->getAtleta();   // ✅ panggil method di model
        return view('user/atleta_index', $data);
    }

    // Dojo
    public function dojoIndex()
    {
        $model = new DojoModel();
        $data['dojo'] = $model->findAll();       // kalau DojoModel belum ada join, cukup findAll()
        return view('user/dojo_index', $data);
    }

    // Treinador
    public function treinadorIndex()
    {
        $model = new TreinadorModel();
        $data['treinador'] = $model->getTreinador();
        return view('user/treinador_index', $data);
    }

    // Competisaun
    public function competisaunIndex()
    {
        $model = new CompetisaunModel();
        $data['competisaun'] = $model->findAll(); // tambahkan join di model kalau perlu
        return view('user/competisaun_index', $data);
    }

    // Participacao
    public function participacaoIndex()
    {
        $model = new ParticipacaoModel();
        $data['participacao'] = $model->getParticipacao();
        return view('user/participacao_index', $data);
    }

    // Ezame Kyu
    public function ezameIndex()
    {
        $model = new EzameKyuModel();
        $data['ezame'] = $model->getEzame();
        return view('user/ezame_index', $data);
    }

    public function lupIndex()
    {
    $model = new AtletalupModel();
    $data['lup'] = $model->findAll();   // ambil semua data
    return view('user/lup_index', $data);
    }

}
