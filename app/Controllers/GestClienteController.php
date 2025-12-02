<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ClienteModel;
use CodeIgniter\HTTP\ResponseInterface;

class GestClienteController extends BaseController
{
    public function index()
    {
        $ClienteModel = new ClienteModel();
        $data = $ClienteModel->getCliente();
        $data = ['cliente' => $data];
        return view('Gest_Cliente/index');
    }
}
