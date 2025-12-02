<?php

namespace App\Models;

use CodeIgniter\Model;

class VentasModel extends Model
{
    protected $table            = 'ventas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idventas',
        'idcliente',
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
        'guia_remision',
        'orden_compra',
        'mto_descuento',
        'mto_gravado',
        'mto_exonerado',
        'mto_gratuito',
        'mto_inafecto',
        'mto_igv',
        'mto_igvgratuito',
        'mto_icbper',
        'mto_total',
        'estado',
        'glosa',
        'estado_resumen',
        'tipo_doc_modificar',
        'numero_referencia',
        'tipo_nc_nd',
        'numero_resumen',
        'numero_resumen_baja',
        'com_baja',
        'motivo_baja',
        'fecha_baja',
        'tk_resumen_doc',
        'tk_resumen_baja',
        'xml',
        'cdr',
        'xmlbaja',
        'cdrbaja',
        'codsunat',
        'status_sunat',
        'fecha_envio_sunat',
        'codsunatbaja',
        'hash',
        'fecha_bd',
        'cod_mov',
        'pdf',
        'codpedido',
        'dir_cliente',
        'desc_global'];

    public function getVentas()
    {
        return $this->findAll();
    }
}
