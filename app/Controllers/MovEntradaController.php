<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class MovEntradaController extends BaseController
{
    public function index()
    {
        return view('Movimiento_Entrada/index');
    }
}
