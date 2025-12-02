<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class MovSalidaController extends BaseController
{
    public function index()
    {
        return view('Movimiento_Salida/index');
    }
}
