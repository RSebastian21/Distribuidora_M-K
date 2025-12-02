<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\DestinatarioModel;

class DestinatarioController extends BaseController
{
    public function getDestinatario()
    {
        $model = new DestinatarioModel();
        $data = $model->getDestinatario();
        return $this->response->setJSON(['data' => $data]);
    }

    public function buscarDestinatario()
    {
        $term = $this->request->getGet('term');
        $model = new DestinatarioModel();
        if ($term === null || $term === '') {
            return $this->response->setJSON(['data' => []]);
        }

        $result = $model->like('nombre', $term)
            ->orLike('documento', $term)
            ->findAll();

        return $this->response->setJSON(['data' => $result]);
    }
}
