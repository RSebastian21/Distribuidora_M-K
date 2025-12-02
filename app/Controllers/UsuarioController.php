<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;
use CodeIgniter\HTTP\ResponseInterface;

class UsuarioController extends BaseController
{
    public function traerUsuarios()
    {
        $usuarioModel = new UsuarioModel();
        $data = $usuarioModel->getUsuarioLogin();
        return $this->response->setJSON(['data' => $data]);
    }

    public function HasheoContra()
    {
        $clave = $this->request->getPost('password');               
        $hashedPassword = password_hash($clave, PASSWORD_DEFAULT);  
        return $this->response->setJSON([                           
            'status' => 'success',
            'password_hash' => $hashedPassword
        ]);
    }
}