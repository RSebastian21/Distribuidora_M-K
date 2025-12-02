<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ComprasModel;
use CodeIgniter\HTTP\ResponseInterface;

class ComprasController extends BaseController
{
    public function getCompras()
    {
        $ComprasModel = new ComprasModel();
        $data = $ComprasModel->getCompras();
        return $this->response->setJSON(['data' => $data]);
    }

}
