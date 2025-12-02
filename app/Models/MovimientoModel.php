<?php

namespace App\Models;

use CodeIgniter\Model;

class MovimientoModel extends Model
{
    protected $table            = 'movimiento';
    protected $primaryKey       = 'idmovimiento';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idmovimiento',
        'idtipo_movimiento',
        'iddocumento',
        'idexistencia_almacen',
        'idusuario',
        'numero',
        'fecha_reg',
        'almacenref',
        'glosa',
        'estado',
        'entrada',
        'salida',
        'valor',
        'igv',
        'codventa',
        'codcompra'];

        public function gestMovimiento()
        {
            return $this->findAll();

        }

}
