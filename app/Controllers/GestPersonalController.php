<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PersonalModel;
use CodeIgniter\HTTP\ResponseInterface;

class GestPersonalController extends BaseController
{
    public function index()
    {
        $PersonalModel = new PersonalModel();
        $personal = $PersonalModel->getPersonal(); 
        $data['personal'] = $personal;
        return view('Gest_Personal/index', $data);
    }
}