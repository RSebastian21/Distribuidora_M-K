<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonalModel extends Model
{

    //DATOS NECESARIOS DE LA TABLA
    protected $table            = 'personal';
    protected $primaryKey       = 'idpersonal';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idpersonal',
        'nombre',
        'documento_identidad',
        'estado',
        'telefono',
        'email',
        'fecha_nac'];
    
    //FUNCIONES DEL MODELO PARA MOSTRAR LOS DATOS
        public function getPersonal()
        {
            return $this
                        //->where('estado', 'ACTIVO') //ESTO FILTRA SOLO LOS QUE ESTAN ACTIVOS
                        ->findAll();
        }
    
    //FUNCION PARA OBTENER LOS DATOS POR ID POR ESO SE USA FIRST
        public function getPersonalById($id)
        {
            return $this->where('idpersonal', $id)->first();
        }

    //FUNCION PARA ACTUALIZAR LOS DATOS AL HABER EDITADO
        public function updatePersonal($id, $data)
        {
            return $this->update($id, $data);
        }

    
}