<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GuiaRemisionModel;
use App\Models\MotivosTrasladoModel;
use App\Models\TransportistaModel; 
use App\Models\DestinatarioModel;
use App\Models\DirDestinatarioModel;
use CodeIgniter\HTTP\ResponseInterface;

class GestGuiaRemisionController extends BaseController
{
    public function index()
    {
        $GuiaRemisionModel = new GuiaRemisionModel(); 
        $MotivosTrasladoModel = new MotivosTrasladoModel();
        $TransportistaModel = new TransportistaModel();
        $DestinarioModel = new DestinatarioModel();
        $DirDestinatarioModel = new DirDestinatarioModel();
        $guiaremision = $GuiaRemisionModel->getGuiaRemision();
        $motivos = $MotivosTrasladoModel->getMotivosTraslado(); 
        $transportistas = $TransportistaModel->getTransportista();
        $destinatario = $DestinarioModel->getDestinatario();
        $dirdestinatario = $DirDestinatarioModel->getDirDestinatario();
        $siguienteNumero = $GuiaRemisionModel->getSiguienteNumero();
        $data['guiaremision'] = $guiaremision;
        $data['motivos'] = $motivos;
        $data['transportistas'] = $transportistas;
        $data['destinatario'] = $destinatario;
        $data['dirdestinatario'] = $dirdestinatario;
        $data['siguiente_numero'] = $siguienteNumero;
        return view('Guia_Remision/index', $data);
    }
}
