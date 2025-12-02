<?php

namespace App\Models;

use CodeIgniter\Model;

class GuiaRemisionModel extends Model
{
    protected $table            = 'guia_remision';
    protected $primaryKey       = 'idguia_remision';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idguia_remision',
        'idtransportista',
        'idalmacen',
        'iddestinatario',
        'idmotivos_traslado',
        'idmodalidad_traslado',
        'idusuario',
        'numero',
        'fecha_emision',
        'fecha_iniciot',
        'peso',
        'numero_bultos',
        'ubigeo_partida',
        'partida',
        'ubigeo_llegada',
        'llegada',
        'estado',
        'glosa',
        'xml',
        'cdr',
        'hash',
        'pdf',
        'codsunat',
        'status_sunat',
        'codsunat_baja',
        'fecha_envio',
        'dni_chofer',
        'placa',
        'tk_sunat'];
        public function getGuiaRemision()
        {
            return $this
                        //->where('estado', 'ACTIVO') //ESTO FILTRA SOLO LOS QUE ESTAN ACTIVOS
                        ->findAll(); 
        }

        public function getSiguienteNumero()
        {
            $ultimo = $this->select('numero')
                ->orderBy('idguia_remision', 'DESC')
                ->first();

            if (!$ultimo || empty($ultimo['numero'])) {
                return '0001-000001';
            }

            $numero = $ultimo['numero'];
            if (preg_match('/^(\d{4})-(\d{6})$/', $numero, $matches)) {
                $serie = $matches[1];
                $correlativo = intval($matches[2]);
                $correlativo++;
                return sprintf('%04d-%06d', $serie, $correlativo);
            }

            return '0001-000001';
        }

}
