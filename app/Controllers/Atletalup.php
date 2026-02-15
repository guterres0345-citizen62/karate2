<?php

namespace App\Controllers;
use App\Models\AtletalupModel;

class Atletalup extends BaseController
{
    public function index()
    {
        $model = new AtletalupModel();
        $data['atletalup'] = $model->findAll();
        return view('atletalup/index', $data);
    }

    public function add()
    {
        return view('atletalup/add');
    }

    public function save()
    {
        $model = new AtletalupModel();

        $file = $this->request->getFile('foto');
        $naranFoto = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $naranFoto = $file->getRandomName();
            $file->move('uploads/atletalup/', $naranFoto);
        }

        $model->save([
            'naran_atleta' => $this->request->getPost('naran_atleta'),
            'sexu'         => $this->request->getPost('sexu'),
            'loron_moris'  => $this->request->getPost('loron_moris'),
            'fatin_moris'  => $this->request->getPost('fatin_moris'),
            'tinan_hahu'   => $this->request->getPost('tinan_hahu'),
            'munisipiu'    => $this->request->getPost('munisipiu'),
            'kyu'          => $this->request->getPost('kyu'),
            'foto'         => $naranFoto
        ]);

        return redirect()->to(base_url('atletalup'));
    }

    public function edit($id)
    {
        $model = new AtletalupModel();
        $data['atletalup'] = $model->find($id);
        return view('atletalup/edit', $data);
    }

    public function update($id)
    {
        $model = new AtletalupModel();
        $dataLama = $model->find($id);

        $file = $this->request->getFile('foto');
        $naranFoto = $dataLama['foto'];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($dataLama['foto'] && file_exists('uploads/atletalup/' . $dataLama['foto'])) {
                unlink('uploads/atletalup/' . $dataLama['foto']);
            }

            $naranFotoFoun = $file->getRandomName();
            $file->move('uploads/atletalup/', $naranFotoFoun);
            $naranFoto = $naranFotoFoun;
        }

        $model->update($id, [
            'naran_atleta' => $this->request->getPost('naran_atleta'),
            'sexu'         => $this->request->getPost('sexu'),
            'loron_moris'  => $this->request->getPost('loron_moris'),
            'fatin_moris'  => $this->request->getPost('fatin_moris'),
            'tinan_hahu'   => $this->request->getPost('tinan_hahu'),
            'munisipiu'    => $this->request->getPost('munisipiu'),
            'kyu'          => $this->request->getPost('kyu'),
            'foto'         => $naranFoto
        ]);

        return redirect()->to(base_url('atletalup'));
    }

    public function delete($id)
    {
        $model = new AtletalupModel();
        $data = $model->find($id);

        if ($data['foto'] && file_exists('uploads/atletalup/' . $data['foto'])) {
            unlink('uploads/atletalup/' . $data['foto']);
        }

        $model->delete($id);
        return redirect()->to(base_url('atletalup'));
    }

   public function dashboard()
{
    $model = new AtletalupModel();
    $data['atletalup'] = $model->findAll();
    return view('dashboard', $data);
}

}
