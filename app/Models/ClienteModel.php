<?php

namespace App\Models;

use CodeIgniter\Model;

class ClienteModel extends Model
{
    protected $table            = 'cliente';
    protected $primaryKey       = 'idcliente';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idcliente',
        'idforma_pago',
        'idzona',
        'nombre',
        'documento',
        'direccion',
        'estado',
        'lineacredito',
        'tipocli'
    ];

    public function getCliente()
    {
        return $this->findAll();
    }

    public function getClienteById($id)
    {
        return $this->where('idcliente', $id)
                    ->first();
    }

    public function updateCliente($id, $data)
    {
        return $this->update($id, $data);
    }

}
