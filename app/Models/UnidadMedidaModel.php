<?php

namespace App\Models;

use CodeIgniter\Model;

class UnidadMedidaModel extends Model
{
    protected $table            = 'unidadmedid';
    protected $primaryKey       = 'ididunidad_medids';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idunidad_medid',
        'descripcion',
        'codinternacional',
        'codimpresion',
        'estado'];

    public function getUnidadMedida()
    {
        return $this->where('estado', 'ACTIVO')
                   ->orderBy('descripcion', 'ASC')
                   ->findAll();
    }

    public function getUnidadMedidaById($id)
    {
        return $this->where('idunidad_medid', $id)->first();
    }
    
    public function updateUnidadMedida($id, $data)
    {
        return $this->update($id, $data);
    }

    public function insertUnidadMedida($data)
    {
        return $this->insert($data);
    }
    
    public function deleteUnidadMedida($id)
    {
        return $this->delete($id);
    }

}