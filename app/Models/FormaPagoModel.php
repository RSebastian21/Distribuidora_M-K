<?php

namespace App\Models;

use CodeIgniter\Model;

class FormaPagoModel extends Model
{
    protected $table            = 'forma_pago';
    protected $primaryKey       = 'idforma_pago';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idforma_pago',
        'descripcion',
        'estado',
        'cant_dias'
    ];

    public function getFormaPago()
    {
        return $this->findAll();
    }



}
