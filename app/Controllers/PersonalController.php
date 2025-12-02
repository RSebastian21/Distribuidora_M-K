<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PersonalModel;
use CodeIgniter\HTTP\ResponseInterface;

class PersonalController extends BaseController
{
    // Obtener todos los datos del personal
    public function getPersonal()
    {
        $personalModel = new PersonalModel();
        $data = $personalModel->getPersonal();
        return $this->response->setJSON(['data' => $data]);
    }
    // Obtener datos de un personal por su ID
    public function getPersonalById($id)
    {
        $personalModel = new PersonalModel();
        $data = $personalModel->getPersonalById($id);
        return $this->response->setJSON($data);
    }
    // Actualizar datos del personal
    public function updatePersonal()
    {
        $personalModel = new PersonalModel();
        $id = $this->request->getPost('idpersonal');
        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'documento_identidad' => $this->request->getPost('documento_identidad'),
            'telefono' => $this->request->getPost('telefono'),
            'email' => $this->request->getPost('email'),
            'estado' => $this->request->getPost('estado')
        ];
        $update = $personalModel->updatePersonal($id, $data);
        if ($update) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 'error']);
        }
    }
    // Agregar nuevo personal
    public function addPersonal()
    {
        $personalModel = new PersonalModel();
        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'documento_identidad' => $this->request->getPost('documento_identidad'),
            'telefono' => $this->request->getPost('telefono'),
            'email' => $this->request->getPost('email'),
            'fecha_nac' => $this->request->getPost('fecha_nac'),
            'estado' => $this->request->getPost('estado')
        ];
        $insert = $personalModel->insert($data);
        if ($insert) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 'error']);
        }
    }
}
