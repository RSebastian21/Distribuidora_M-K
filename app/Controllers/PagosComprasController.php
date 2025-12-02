<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PagosCompraModel;
use CodeIgniter\HTTP\ResponseInterface;

class PagosComprasController extends BaseController
{
    public function getPagosCompras()
    {
        $PagosCompraModel = new PagosCompraModel();
        $data = $PagosCompraModel->getPagosCompras();
        return $this->response->setJSON(['data' => $data]);
    }
}
