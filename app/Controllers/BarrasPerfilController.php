<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BarrasPerfilModel;
use CodeIgniter\HTTP\ResponseInterface;

class BarrasPerfilController extends BaseController
{
    public function getBarrasPerfil()
    {
        $BarrasModel = new BarrasPerfilModel();
        $data = $BarrasModel->getBarrasPerfil();
        return $this->response->setJSON(['data' => $data]);
    }
}
