<?php

namespace App\Models;

use CodeIgniter\Model;

class MotivosTrasladoModel extends Model
{
    protected $table            = 'motivos_traslado';
    protected $primaryKey       = 'idmotivos_traslado';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idmotivos_traslado',
        'descripcion'];

    public function getMotivosTraslado()
    {
        return $this->findAll();
    }

    public function getMotivosTrasladoById($id)
    {
        return $this->where('idmotivos_traslado', $id)->first();
    }
}
