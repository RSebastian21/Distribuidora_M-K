<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TransportistaModel;

class TransportistaController extends BaseController
{
    // Mostrar todos los datos del transportista en la tabla
    public function getTransportista()
    {
        $transportistaModel = new TransportistaModel();
        $data = $transportistaModel->getTransportista();
        return $this->response->setJSON(['data' => $data]);
    }


    // Obtener datos de un transportista por su ID
    public function getTransportistaById($id)
    {
        $transportistaModel = new TransportistaModel();
        $data = $transportistaModel->getTransportistaById($id);
        return $this->response->setJSON($data);
    }

    // ACTUALIZAR LOS DATOS DEL TRANSPORTISTA
    public function updateTransportista()
    {
        $transportistaModel = new TransportistaModel();
        $id = $this->request->getPost('idtransportista');
        $data = [
            'descripcion' => $this->request->getPost('descripcion'),
            'direccion' => $this->request->getPost('direccion'),
            'ruc' => $this->request->getPost('ruc'),
            'estado' => $this->request->getPost('estado')
        ];
        $update = $transportistaModel->updateTransportista($id, $data);
        if ($update) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 'error']);
        }
    }

    //AGREGAR NUEVO TRANSPORTISTA
    public function addTransportista()
    {
        $transportistaModel = new TransportistaModel();
        $data = [
            'descripcion' => $this->request->getPost('descripcion'),
            'direccion'   => $this->request->getPost('direccion'),
            'ruc'         => $this->request->getPost('ruc'),
            'estado'      => $this->request->getPost('estado')
        ];
        $insert = $transportistaModel->insert($data);
        if ($insert) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 'error']);
        }
    }
    public function buscarTransportista()
    {
        $term = $this->request->getGet('term');
        $transportistaModel = new TransportistaModel();

        $result = $transportistaModel->like('descripcion', $term)
            ->orLike('ruc', $term)
            ->findAll();
        return $this->response->setJSON(['data' => $result]);
    }
}
