<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class GestProveedorController extends BaseController
{
    public function index()
    {
        return view('Gest_Proveedor/index');
    }
}
