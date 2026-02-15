<?php

namespace App\Controllers;
use App\Models\ParticipacaoModel;
use App\Models\AtletaModel;
use App\Models\TreinadorModel;
use App\Models\CompetisaunModel;

class Participacao extends BaseController
{
    protected $ParticipacaoModel;

    public function __construct()
    {
        $this->ParticipacaoModel = new ParticipacaoModel();
    }

    // tampilkan semua data dengan join
    public function index()
    {
        $data['participacao'] = $this->ParticipacaoModel->getParticipacao(); // ✅ pakai join
        return view('participacao/index', $data);
    }

    // form tambah
    public function add()
    {
        $atletaModel      = new AtletaModel();
        $treinadorModel   = new TreinadorModel();
        $competisaunModel = new CompetisaunModel();

        $data['atleta']      = $atletaModel->findAll();
        $data['treinador']   = $treinadorModel->findAll();
        $data['competisaun'] = $competisaunModel->findAll();

        return view('participacao/add', $data);
    }

    // simpan data baru
    public function store()
    {
        $this->ParticipacaoModel->save([
            'id_atleta'      => $this->request->getPost('id_atleta'),
            'id_competisaun' => $this->request->getPost('id_competisaun'),
            'id_treinador'   => $this->request->getPost('id_treinador'),
            'posisaun'       => $this->request->getPost('posisaun'),
            'resultado'      => $this->request->getPost('resultado'),
        ]);
        return redirect()->to(base_url('participacao'))
                         ->with('success', 'Participacao foun aumenta!');
    }

    // form edit
    public function edit($id)
    {
        $data['participacao'] = $this->ParticipacaoModel->getParticipacaoById($id);

        if (!$data['participacao']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Participacao ID $id laiha");
        }

        $atletaModel      = new AtletaModel();
        $treinadorModel   = new TreinadorModel();
        $competisaunModel = new CompetisaunModel();

        $data['atleta']      = $atletaModel->findAll();
        $data['treinador']   = $treinadorModel->findAll();
        $data['competisaun'] = $competisaunModel->findAll();

        return view('participacao/edit', $data);
    }

    // proses update
    public function update($id)
    {
        $this->ParticipacaoModel->update($id, [
            'id_atleta'      => $this->request->getPost('id_atleta'),
            'id_competisaun' => $this->request->getPost('id_competisaun'),
            'id_treinador'   => $this->request->getPost('id_treinador'),
            'posisaun'       => $this->request->getPost('posisaun'),
            'resultado'      => $this->request->getPost('resultado'),
        ]);

        return redirect()->to(base_url('participacao'))
                         ->with('success', 'Dadus Participacao atualiza ho susesu!');
    }

    // hapus data
    public function delete($id)
    {
        $participacao = $this->ParticipacaoModel->find($id);

        if (!$participacao) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Participacao ID $id laiha");
        }

        $this->ParticipacaoModel->delete($id);

        return redirect()->to(base_url('participacao'))
                         ->with('success', 'Dadus Participacao hamoos ho susesu!');
    }
}
