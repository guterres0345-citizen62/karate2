<?php

 namespace App\Controllers;

 use App\Models\AtletalupModel;
 use App\Models\CompetisaunModel;
 use App\Models\AtletaModel;
 use App\Models\TreinadorModel;

 class Dashboard extends BaseController
 {
    public function index()
    {
    $model = new AtletalupModel();
    $data['atletalup'] = $model->findAll();
    $model = new CompetisaunModel();
    $data['competisaun'] = $model->findAll();
     $model = new AtletaModel();
    $data['atleta'] = $model->findAll();
    $model = new TreinadorModel();
    $data['treinador'] = $model->findAll();
    return view('dashboard', $data);
     }
 }
