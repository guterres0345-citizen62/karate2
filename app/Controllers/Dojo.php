<?php

namespace App\Controllers;
use App\Models\DojoModel;

class Dojo extends BaseController
{
    protected $DojoModel;

    public function __construct()
    {
        $this->DojoModel = new DojoModel();
    }

    public function index(): string
    {
        $data['dojo'] = $this->DojoModel->findAll();
        return view('dojo/index', $data);
    }

    public function add()
    {
        return view('dojo/add');
    }

    public function store()
    {
        $this->DojoModel->save([
            'id_dojo'        => $this->request->getPost('id_dojo'),
            'naran_dojo'     => $this->request->getPost('naran_dojo'),
            'fatin_dojo'     => $this->request->getPost('fatin_dojo'),
            'naran_treinador'=> $this->request->getPost('naran_treinador'),
        ]);
        return redirect()->to('dojo')->with('success', 'Dojo foun aumenta!');
    }

    public function edit($id)
    {
        $data['dojo'] = $this->DojoModel->find($id);

        if (!$data['dojo']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Dojo ID $id laiha");
        }

        return view('dojo/edit', $data);
    }

    public function update($id)
    {
        $this->DojoModel->update($id, [
            'naran_dojo'     => $this->request->getPost('naran_dojo'),
            'fatin_dojo'     => $this->request->getPost('fatin_dojo'),
            'naran_treinador'=> $this->request->getPost('naran_treinador'),
        ]);

        return redirect()->to(base_url('dojo'))
                         ->with('success', 'Dadus Dojo atualiza ho susesu!');
    }

    public function delete($id)
    {
        $dojo = $this->DojoModel->find($id);

        if (!$dojo) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Dojo ID $id laiha");
        }

        $this->DojoModel->delete($id);

        return redirect()->to(base_url('dojo'))
                         ->with('success', 'Dadus Dojo hamoos ho susesu!');
    }
}
