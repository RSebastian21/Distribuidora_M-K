<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\SeriesCorrelativosModel;
class SeriesCorrelativosController extends BaseController
{
    public function getSeriesCorrelativos()
    {
        $SeriesCorrelativosModel = new SeriesCorrelativosModel();
        $data = $SeriesCorrelativosModel->getSeriesCorrelativos();
        return $this->response->setJSON(['data' => $data]);
    }
}
