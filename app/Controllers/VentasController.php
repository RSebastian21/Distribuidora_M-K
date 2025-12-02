<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\VentasModel;
use CodeIgniter\HTTP\ResponseInterface;

class VentasController extends BaseController
{
    public function getVentas()
    {
        $VentasModel = new VentasModel();
        $data = $VentasModel->getVentas();
        return $this->response->setJSON(['data' => $data]);
    }
}
