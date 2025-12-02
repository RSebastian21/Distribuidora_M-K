<?php

namespace App\Models;

use CodeIgniter\Model;

class DirDestinatarioModel extends Model
{
    protected $table            = 'dir_destinatario';
    protected $primaryKey       = 'iddir_destinatario';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['iddir_destinatario',
        'iddestinatario',
        'ubigeo',
        'direccion'];

    public function getDirDestinatario()
    {
        return $this->findAll();
    }

    public function getDirDestinatarioById($iddir_destinatario)
    {
        return $this->where('iddir_destinatario', $iddir_destinatario)->first();
    }
}
