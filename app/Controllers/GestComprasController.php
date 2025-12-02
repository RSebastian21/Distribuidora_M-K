<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ComprasModel;
use CodeIgniter\HTTP\ResponseInterface;

class GestComprasController extends BaseController
{
    public function index()
    {
        $ComprasModel = new ComprasModel();
        $data = $ComprasModel->getCompras();
        $data = ['compras' => $data];
        return view('Gest_Compras/index');
    }
}
