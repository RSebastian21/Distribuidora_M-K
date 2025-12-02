<?php

namespace App\Models;

use CodeIgniter\Model;

class DestinatarioModel extends Model
{
    protected $table            = 'destinatario';
    protected $primaryKey       = 'iddestinatario';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['iddestinatario',
        'tipo_doc',
        'documento',
        'nombre',
        'estado'];
        
        public function getDestinatario()
        {
            return $this->findAll();
        }


}
