<?php

namespace App\Controllers;
use App\Models\TreinadorModel;
use App\Models\DojoModel;

class Treinador extends BaseController
{
    protected $TreinadorModel;

    public function __construct()
    {
        $this->TreinadorModel = new TreinadorModel();
    }

    // tampilkan semua data dengan join dojo
    public function index()
    {
        $data['treinador'] = $this->TreinadorModel->getTreinador(); // ✅ pakai join
        return view('treinador/index', $data);
    }

    // form tambah
    public function add()
    {
        $dojoModel = new DojoModel();
        $data['dojo'] = $dojoModel->findAll(); // dropdown dojo
        return view('treinador/add', $data);
    }

    // simpan data baru
    public function store()
    {
        $this->TreinadorModel->save([
            'naran_treinador' => $this->request->getPost('naran_treinador'),
            'sexu'            => $this->request->getPost('sexu'),
            'loron_moris'     => $this->request->getPost('loron_moris'),
            'kg_kilo'         => $this->request->getPost('kg_kilo'),
            'no_telefone'     => $this->request->getPost('no_telefone'),
            'munisipiu'       => $this->request->getPost('munisipiu'),
            'id_dojo'         => $this->request->getPost('id_dojo'),
        ]);
        return redirect()->to(base_url('treinador'))
                         ->with('success', 'Treinador foun aumenta!');
    }

    // form edit
    public function edit($id)
    {
        $data['treinador'] = $this->TreinadorModel->getTreinadorById($id);

        if (!$data['treinador']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Treinador ID $id laiha");
        }

        $dojoModel = new DojoModel();
        $data['dojo'] = $dojoModel->findAll(); // dropdown dojo

        return view('treinador/edit', $data);
    }

    // proses update
    public function update($id)
    {
        $this->TreinadorModel->update($id, [
            'naran_treinador' => $this->request->getPost('naran_treinador'),
            'sexu'            => $this->request->getPost('sexu'),
            'loron_moris'     => $this->request->getPost('loron_moris'),
            'kg_kilo'         => $this->request->getPost('kg_kilo'),
            'no_telefone'     => $this->request->getPost('no_telefone'),
            'munisipiu'       => $this->request->getPost('munisipiu'),
            'id_dojo'         => $this->request->getPost('id_dojo'),
        ]);

        return redirect()->to(base_url('treinador'))
                         ->with('success', 'Dadus Treinador atualiza ho susesu!');
    }

    // hapus data
    public function delete($id)
    {
        $treinador = $this->TreinadorModel->find($id);

        if (!$treinador) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Treinador ID $id laiha");
        }

        $this->TreinadorModel->delete($id);

        return redirect()->to(base_url('treinador'))
                         ->with('success', 'Dadus Treinador hamoos ho susesu!');
    }
}
