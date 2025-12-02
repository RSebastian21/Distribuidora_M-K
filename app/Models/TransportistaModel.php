<?php

namespace App\Models;

use CodeIgniter\Model;

class TransportistaModel extends Model
{
    protected $table            = 'transportista';
    protected $primaryKey       = 'idtransportista';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idtransportista',
        'descripcion',
        'estado',
        'ruc',
        'direccion'
    ];
     // FUNCION PARA MOSTRAR LOS DATO EN LA DATATABLE
    public function getTransportista()
    {
        return $this->findAll();
    }

    //FUNCION PARA OBTENER LOS DATOS POR ID PARA EDITAR
    public function getTransportistaById($id)
    {
        return $this->where('idtransportista', $id)
                    ->first();
    }

    //FUNCION PARA ACTUALIZAR LOS DATOS AL HABER EDITADO
    public function updateTransportista($id, $data)
    {
        return $this->update($id, $data);
    }

}


