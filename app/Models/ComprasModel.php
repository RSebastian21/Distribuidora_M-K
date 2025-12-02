<?php

namespace App\Models;

use CodeIgniter\Model;

class ComprasModel extends Model
{
    protected $table            = 'compras';
    protected $primaryKey       = 'idcompras';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idcompras',
        'idproveedor',
        'idalmacen',
        'idperiodo',
        'idforma_pago',
        'idmoneda',
        'iddocumento',
        'idusuario',
        'numero',
        'fecha_doc',
        'fecha_vcto',
        'tpcambio',
        'orden_compra',
        'mto_descuento',
        'mto_gravado',
        'mto_exonerado',
        'mto_gratuito',
        'mto_inafecto',
        'mto_igv',
        'mto_icbper',
        'mto_total',
        'mto_otrtributos',
        'estado',
        'glosa',
        'fecha_bd',
        'es_gasto'
    ];

    public function getCompras()
    {
        return $this->findAll();
    }
    
    public function getComprasById($id)
    {
        return $this->where('idcompras', $id)
                    ->first();
    }
    public function updateCompras($id, $data)
    {
        return $this->update($id, $data);
    }
}
