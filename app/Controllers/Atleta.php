<?php

namespace App\Controllers;
use App\Models\AtletaModel;
use App\Models\DojoModel;

class Atleta extends BaseController
{
    protected $AtletaModel;

    public function __construct()
    {
        $this->AtletaModel = new AtletaModel();
    }

    // tampilkan semua data dengan join dojo
    public function index()
    {
        $data['atleta'] = $this->AtletaModel->getAtleta(); // pakai join
        return view('atleta/index', $data);
    }

    // form tambah
    public function add()
    {
        $dojoModel = new DojoModel();
        $data['dojo'] = $dojoModel->findAll(); // dropdown dojo
        return view('atleta/add', $data);
    }

    // simpan data baru
   public function store()
{
    $this->AtletaModel->save([
        'naran_atleta'   => $this->request->getPost('naran_atleta'),
        'sexu'           => $this->request->getPost('sexu'),
        'loron_moris'    => $this->request->getPost('loron_moris'),
        'kg_kilo'        => $this->request->getPost('kg_kilo'),
        'no_telefone'    => $this->request->getPost('no_telefone'),
        'munisipiu'      => $this->request->getPost('munisipiu'),
        'id_dojo'        => $this->request->getPost('id_dojo'),
    ]);

    return $this->response->setJSON(['success' => true]);
}


    // form edit
    public function edit($id)
    {
        $data['atleta'] = $this->AtletaModel->getAtletaById($id);

        if (!$data['atleta']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Atleta ID $id laiha");
        }

        $dojoModel = new DojoModel();
        $data['dojo'] = $dojoModel->findAll(); // dropdown dojo

        return view('atleta/edit', $data);
    }

    // proses update
    public function update($id)
    {
        $this->AtletaModel->update($id, [
            'naran_atleta'   => $this->request->getPost('naran_atleta'),
            'sexu'           => $this->request->getPost('sexu'),
            'loron_moris'    => $this->request->getPost('loron_moris'),
            'kg_kilo'        => $this->request->getPost('kg_kilo'),
            'no_telefone'    => $this->request->getPost('no_telefone'),
            'munisipiu'      => $this->request->getPost('munisipiu'),
            'id_dojo'        => $this->request->getPost('id_dojo'),
        ]);

        return redirect()->to(base_url('atleta'))
                         ->with('success', 'Dadus Atleta atualiza ho susesu!');
    }

    // hapus data
    public function delete($id)
    {
        $atleta = $this->AtletaModel->find($id);

        if (!$atleta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Atleta ID $id laiha");
        }

        $this->AtletaModel->delete($id);

        return redirect()->to(base_url('atleta'))
                         ->with('success', 'Dadus Atleta hamoos ho susesu!');
    }
}
