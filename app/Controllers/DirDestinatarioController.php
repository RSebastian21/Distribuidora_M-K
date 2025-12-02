<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\DirDestinatarioModel;

class DirDestinatarioController extends BaseController
{
    public function getDirDestinatario()
    {
        $model = new DirDestinatarioModel();
        $data = $model->getDirDestinatario();
        return $this->response->setJSON(['data' => $data]);
    }

    public function getByDestinatario($iddestinatario)
    {
        $model = new DirDestinatarioModel();
        $rows = $model->where('iddestinatario', $iddestinatario)->findAll();
        return $this->response->setJSON(['data' => $rows]);
    }
}
