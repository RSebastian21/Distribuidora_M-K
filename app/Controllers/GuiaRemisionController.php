<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\GuiaRemisionModel;

class GuiaRemisionController extends BaseController
{
    public function getGuiaRemision()
    {
        $GuiaRemisionModel = new GuiaRemisionModel();
        $data = $GuiaRemisionModel->getGuiaRemision();
        return $this->response->setJSON(['data' => $data]);
    }
}
