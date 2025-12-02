<?php

namespace App\Models;

use CodeIgniter\Model;

class PagosCompraModel extends Model
{
    protected $table            = 'pagos_compras';
    protected $primaryKey       = 'idpagos_compras';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idpagos_compras',
        'idcompras',
        'monto',
        'numero_op',
        'glosa',
        'estado',
        'fecha_pago'
    ];
    public function getPagosCompras()
    {
        return $this->findAll();
    }

}
