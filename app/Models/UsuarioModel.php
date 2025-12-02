<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table            = 'usuario';
    protected $primaryKey       = 'idusuario';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'idusuario',
        'idperfil',
        'descripcion',
        'password',
        'email',
        'estado',
        'idpersonal'
    ];

    public function getUsuarioLogin()
    {
        return $this->select('idusuario, descripcion')
            ->where('estado', 'ACTIVO')
            ->findAll();
    }


    public function getUser($usuarioId, $clave)
    {
        $user = $this
            ->select('idusuario, descripcion, idperfil, password')
            ->where('idusuario', $usuarioId)
            ->where('estado', 'ACTIVO')
            ->first();
        if ($user) {

            $passwordCheck = password_verify($clave, $user['password']);
            if ($passwordCheck) {
                return $user; // La contraseña es correcta
            }
        }
        return null; // Usuario inactivo o contraseña incorrecta
    }
}