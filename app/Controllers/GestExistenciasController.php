<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class GestExistenciasController extends BaseController
{
    public function index()
    {
        return view('Gest_Existencias_Alm/index');
    }
}
