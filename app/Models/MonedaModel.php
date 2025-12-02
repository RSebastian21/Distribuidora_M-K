<?php

namespace App\Models;

use CodeIgniter\Model;

class MonedaModel extends Model
{
    protected $table            = 'moneda';
    protected $primaryKey       = 'idmoneda';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idmoneda',
        'descripcion',
        'estado',
        'csunat'
    ];
    public function getMonedas()
    {
        return $this->findAll();
    }

    public function getMonedaActivas()
    {
        return $this->where('estado', 'ACTIVO')
                   ->findAll(); 
    }

    // Traer moneda por ID
    public function getMonedaById($id)
    {
        return $this->where('idmoneda', $id)->first();
    }

    // Actualizar moneda
    public function updateMoneda($id, $data)
    {
        return $this->update($id, $data);
    }

    
    public function insertMoneda($data)
    {
        return $this->insert($data);
    }

   
    public function deleteMoneda($id)
    {
        return $this->delete($id);
    }

}
