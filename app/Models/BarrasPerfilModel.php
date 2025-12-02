<?php

namespace App\Models;

use CodeIgniter\Model;

class BarrasPerfilModel extends Model
{
    protected $table            = 'barras_perfil';
    protected $primaryKey       = 'idbarras_perfil';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['idbarras_perfil',
        'descripcion',
        'padre',
        'ruta',
        'logo',
        'idperfil',
        'estado'];

    public function geturlsxperfil($codigo_perfil)
    {
        return $this->select('idbarras_perfil, ruta')
                    ->where('idperfil',$codigo_perfil)
                    ->findAll();
                    
    }
    public function getBarrasPerfil()
    {
        return $this
                        //->where('estado', 'ACTIVO') //ESTO FILTRA SOLO LOS QUE ESTAN ACTIVOS
                        ->findAll();
    }

    /**
     * Devuelve el menú anidado (padres con sus hijos) para un perfil dado.
     * Si no se pasa $codigo_perfil devuelve todos los registros agrupados por padre.
     *
     * @param int|null $codigo_perfil
     * @return array
     */
    public function getMenuByPerfil($codigo_perfil = null)
    {
        // Traer todos los items (filtrando por perfil si se indicó)
        $builder = $this;
        if (!is_null($codigo_perfil)) {
            $all = $this->where('idperfil', $codigo_perfil)
                        ->orderBy('idbarras_perfil', 'ASC')
                        ->findAll();
        } else {
            $all = $this->orderBy('idbarras_perfil', 'ASC')->findAll();
        }

        // Construir un mapa de items por id y añadir array 'children' en cada uno
        $items = [];
        foreach ($all as $row) {
            $row['children'] = [];
            $items[$row['idbarras_perfil']] = $row;
        }

        // Ensamblar árbol: si un item tiene padre y existe en el mapa, lo añadimos como hijo
        $tree = [];
        foreach ($items as $id => &$item) {
            $padre = isset($item['padre']) ? $item['padre'] : null;
            if (!empty($padre) && isset($items[$padre])) {
                // Añadir referencia al hijo en el padre
                $items[$padre]['children'][] = &$item;
            } else {
                // Si no tiene padre válido, es raíz
                $tree[] = &$item;
            }
        }

        // Devolver el árbol (puede tener varios niveles: padres->subpadres->hijos...)
        return $tree;
    }


}
