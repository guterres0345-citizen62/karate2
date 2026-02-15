<?php

namespace App\Controllers;
use App\Models\CompetisaunModel;

class Competisaun extends BaseController
{
    protected $CompetisaunModel;

    public function __construct()
    {
        $this->CompetisaunModel = new CompetisaunModel();
    }

    public function index(): string
    {
        $data['competisaun'] = $this->CompetisaunModel->findAll();
        return view('competisaun/index', $data);
    }

    public function add()
    {
        return view('competisaun/add');
    }

    public function store()
    {
        $this->CompetisaunModel->save([
            'id_competisaun'   => $this->request->getPost('id_competisaun'),
            'naran_competisaun'=> $this->request->getPost('naran_competisaun'),
            'loron_competisaun'=> $this->request->getPost('loron_competisaun'),
            'fatin_competisaun'=> $this->request->getPost('fatin_competisaun'),
        ]);
        return redirect()->to('competisaun')->with('success', 'Competisaun foun aumenta!');
    }

    public function edit($id)
    {
        $data['competisaun'] = $this->CompetisaunModel->find($id);

        if (!$data['competisaun']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Competisaun ID $id laiha");
        }

        return view('competisaun/edit', $data);
    }

    public function update($id)
    {
        $this->CompetisaunModel->update($id, [
            'naran_competisaun'=> $this->request->getPost('naran_competisaun'),
            'loron_competisaun'=> $this->request->getPost('loron_competisaun'),
            'fatin_competisaun'=> $this->request->getPost('fatin_competisaun'),
        ]);

        return redirect()->to(base_url('competisaun'))
                         ->with('success', 'Dadus Competisaun atualiza ho susesu!');
    }

    public function delete($id)
    {
        $competisaun = $this->CompetisaunModel->find($id);

        if (!$competisaun) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Competisaun ID $id laiha");
        }

        $this->CompetisaunModel->delete($id);

        return redirect()->to(base_url('competisaun'))
                         ->with('success', 'Dadus Competisaun hamoos ho susesu!');
    }
}
