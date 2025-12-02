<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;
use CodeIgniter\HTTP\ResponseInterface;

class LoginController extends BaseController
{
    public function index()
    {
        $UsuarioModel = new UsuarioModel();
        $data = $UsuarioModel->getUsuarioLogin();
        $data = ['usuarios' => $data];
        return view('login/index', $data);
    }

    public function login()
    {
        $usuarioModel = new UsuarioModel();
        $session = session();
        $usuarioId = $this->request->getPost('usuario');
        $clave     = $this->request->getPost('clave');
        $user = $usuarioModel->getUser($usuarioId, $clave);
        //log_message('error','Datos de usuario:'.print_r($user,true));
        if ($user) {
            $sessionData = [
                'idusuario'   => $user['idusuario'],
                'idperfil'    => $user['idperfil'],
                'descripcion' => $user['descripcion'],
                'is_logged'   => true,
            ];
            $session->set($sessionData);
            return $this->response->setJSON(['success' => true]);
        } else{
            return $this->response->setJSON(['success' => false, 'message' => 'Usuario o Contraseña incorrecta']);
        }
    }
    
    public function logout()
    {
        $session=session();
        $session->destroy();
        return redirect()->to('/login');

    }
        // // Crear sesión
        // session()->set([
        //     'idusuario' => $user['idusuario'],
        //     'idperfil'  => $user['idperfil'],
        //     'usuario'   => $user['descripcion'],
        //     'is_logged' => true
        // ]);

        // return $this->response->setJSON([
        //     'success' => true,
        //     'usuario' => $user['descripcion']
        // ]);
    };