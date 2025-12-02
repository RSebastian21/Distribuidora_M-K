<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\VentasModel;
use CodeIgniter\HTTP\ResponseInterface;

class GestVentasController extends BaseController
{
    public function index()
    {
        $VentasModel = new VentasModel();
        $data = $VentasModel->getVentas();
        $data = ['ventas' => $data];
        return view('Gest_Ventas/index');
    }
}
