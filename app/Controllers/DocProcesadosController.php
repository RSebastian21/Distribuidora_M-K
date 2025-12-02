<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class DocProcesadosController extends BaseController
{
    public function index()
    {
        return view('Documentos_Procesados/index');
    }
}
