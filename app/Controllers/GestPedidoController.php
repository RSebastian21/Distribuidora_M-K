<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class GestPedidoController extends BaseController
{
    public function index()
    {
        return view('Gest_Pedido/index');
    }
}
