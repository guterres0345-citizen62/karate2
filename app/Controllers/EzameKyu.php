<?php

namespace App\Controllers;
use App\Models\EzameKyuModel;
use App\Models\TreinadorModel;
use App\Models\AtletaModel;

class EzameKyu extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new EzameKyuModel();
    }

    public function index()
    {
        $data['ezame'] = $this->model->getEzame(); // ✅ pakai join
        return view('ezame_kyu/index', $data);
    }

    public function add()
    {
        $treinadorModel = new TreinadorModel();
        $atletaModel    = new AtletaModel();

        $data['treinador'] = $treinadorModel->findAll();
        $data['atleta']    = $atletaModel->findAll();

        return view('ezame_kyu/add', $data);
    }

    public function store()
    {
        $this->model->save([
            'id_atleta'    => $this->request->getPost('id_atleta'),
            'nivel_kyu'    => $this->request->getPost('nivel_kyu'),
            'loron_troka'  => $this->request->getPost('loron_troka'),
            'id_treinador' => $this->request->getPost('id_treinador'),
        ]);
        return redirect()->to(base_url('ezame_kyu'))
                         ->with('success', 'Ezame Kyu foun aumenta!');
    }

    public function edit($id)
    {
        $data['ezame'] = $this->model->getEzameById($id);

        if (!$data['ezame']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("ID Ezame $id laiha");
        }

        $treinadorModel = new TreinadorModel();
        $atletaModel    = new AtletaModel();

        $data['treinador'] = $treinadorModel->findAll();
        $data['atleta']    = $atletaModel->findAll();

        return view('ezame_kyu/edit', $data);
    }

    public function update($id)
    {
        $this->model->update($id, [
            'id_atleta'    => $this->request->getPost('id_atleta'),
            'nivel_kyu'    => $this->request->getPost('nivel_kyu'),
            'loron_troka'  => $this->request->getPost('loron_troka'),
            'id_treinador' => $this->request->getPost('id_treinador'),
        ]);

        return redirect()->to(base_url('ezame_kyu'))
                         ->with('success', 'Dadus Ezame Kyu atualiza ho susesu!');
    }

    public function delete($id)
    {
        $ezame = $this->model->find($id);

        if (!$ezame) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("ID Ezame $id laiha");
        }

        $this->model->delete($id);

        return redirect()->to(base_url('ezame_kyu'))
                         ->with('success', 'Dadus Ezame Kyu hamoos ho susesu!');
    }
}
