<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class GestTransferenciaController extends BaseController
{
    public function index()
    {
        return view('gest_transferencia/index');
    }
}
