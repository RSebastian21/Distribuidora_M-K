<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class GestArticuloController extends BaseController
{
    public function index()
    {
        return view('Gest_Articulo/index');
    }
}
