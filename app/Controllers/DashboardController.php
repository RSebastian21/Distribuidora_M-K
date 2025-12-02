<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BarrasPerfilModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $session = session();
        $perfilId = $session->get('idperfil') ?? null;

        $barrasModel = new BarrasPerfilModel();
        $menu = $barrasModel->getMenuByPerfil($perfilId);

        $data = ['menu' => $menu];
        return view('Dashboard/index', $data);
    }
}
