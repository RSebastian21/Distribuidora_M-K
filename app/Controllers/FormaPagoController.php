<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\FormaPagoModel;
use CodeIgniter\HTTP\ResponseInterface;

class FormaPagoController extends BaseController
{
    public function getFormaPago()
    {
        $FormaPagoModel = new FormaPagoModel();
        $data = $FormaPagoModel->getFormaPago();
        return $this->response->setJSON(['data' => $data]);
    }
}
