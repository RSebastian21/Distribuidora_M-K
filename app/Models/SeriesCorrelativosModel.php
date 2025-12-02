<?php

namespace App\Models;

use CodeIgniter\Model;

class SeriesCorrelativosModel extends Model
{
    protected $table            = 'series_correlativos';
    protected $primaryKey       = 'idseries_correlativos';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idseries_correlativos',
        'iddocumento',
        'idsucursal',
        'serie',
        'correlativo',
        'estado',
        'uso'
    ];
    public function getSeriesCorrelativos()
    {
        return $this->findAll();
    }
    public function getSeriesCorrelativosById($id)
    {
        return $this->where('idseries_correlativos', $id)->first();
    }

    // Devuelve la serie-correlativo formateado, eligiendo una fila activa si existe
    public function getSiguienteNumeroGuia(?int $iddocumento = null, ?int $idsucursal = null): string
    {
        $builder = $this->select(['serie', 'correlativo'])
            ->orderBy('idseries_correlativos', 'DESC');

        if ($iddocumento !== null) {
            $builder->where('iddocumento', $iddocumento);
        }
        if ($idsucursal !== null) {
            $builder->where('idsucursal', $idsucursal);
        }
        // Preferir registros activos si existen
        $row = $builder->where('estado', 'ACTIVO')->first();
        if (!$row) {
            $row = $this->select(['serie', 'correlativo'])
                ->orderBy('idseries_correlativos', 'DESC')
                ->first();
        }

        if (!$row) {
            return '0001-000001';
        }

        $serie = isset($row['serie']) ? (string) $row['serie'] : '0001';
        $correlativo = isset($row['correlativo']) ? (int) $row['correlativo'] : 0;
        $correlativo += 1; // siguiente
        return sprintf('%04d-%06d', (int) $serie, $correlativo);
    }
}
