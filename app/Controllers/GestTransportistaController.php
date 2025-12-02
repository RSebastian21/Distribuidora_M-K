<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransportistaModel;
use CodeIgniter\HTTP\ResponseInterface;

class GestTransportistaController extends BaseController
{
    public function index()
    {
        $TransportistaModel = new TransportistaModel();
        $data = $TransportistaModel->getTransportista();
        $data = ['transportista' => $data];
        return view('Gest_Transportista/index', $data);
    }
}