<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class GestAlmacenController extends BaseController
{
    public function index()
    {
        return view('Gest_Almacen/index');
    }
}
