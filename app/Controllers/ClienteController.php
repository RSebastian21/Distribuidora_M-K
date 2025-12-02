<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ClienteModel;
use CodeIgniter\HTTP\ResponseInterface;

class ClienteController extends BaseController
{
    public function getCliente()
    {
        $ClienteModel = new ClienteModel();
        $data = $ClienteModel->getCliente();
        return $this->response->setJSON(['data' => $data]);
    }

    public function getClienteById($id)
    {
        $ClienteModel = new ClienteModel();
        $data = $ClienteModel->getClienteById($id);
        return $this->response->setJSON($data);
    }

    // ACTUALIZAR LOS DATOS DEL TRANSPORTISTA
    public function updateCliente()
    {
        $ClienteModel = new ClienteModel();
        $id = $this->request->getPost('idcliente');
        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'documento' => $this->request->getPost('documento'),
            'direccion' => $this->request->getPost('direccion'),
            'idforma_pago' => $this->request->getPost('idforma_pago'),
            'idzona' => $this->request->getPost('idzona'),
            'lineacredito' => $this->request->getPost('lineacredito'),
            'tipocli' => $this->request->getPost('tipocli'),
            'estado' => $this->request->getPost('estado')
        ];
        $update = $ClienteModel->updateCliente($id, $data);
        if ($update) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 'error']);
        }
    }
    public function addCliente()
    {
        $ClienteModel = new ClienteModel();
        $data = [
            'nombre' => $this->request->getPost('nombre'),
            'documento'   => $this->request->getPost('documento'),
            'direccion'         => $this->request->getPost('direccion'),
            'idforma_pago' => $this->request->getPost('idforma_pago') ?? null,
            'idzona' => $this->request->getPost('idzona') ?? null,
            'lineacredito' => $this->request->getPost('lineacredito') ?? 0,
            'tipocli' => $this->request->getPost('tipocli') ?? null,
            'estado'      => $this->request->getPost('estado') ?? 'ACTIVO'
        ];
        $insert = $ClienteModel->insert($data);
        if ($insert) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 'error']);
        }
    }

}


