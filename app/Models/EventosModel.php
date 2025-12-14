<?php

namespace App\Models;

use CodeIgniter\Model;

class EventosModel extends Model
{
    protected $table            = 'eventos';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nombre','fecha','lugar_id','organizador_id'] ;
  public function getLugaresOrganizadores()
    {
        return $this->select('Eventos.*,lugares.nombre as lugares_nombre, rolesorganizador.nombre as organizador_nombre')
                    ->join('lugares', 'lugares.id = Eventos.lugar_id', 'inner') // LEFT JOIN para no perder pedidos si borraste al cliente (si no usas restricciones)
                    ->join('rolesorganizador', 'rolesorganizador.id = Eventos.organizador_id', 'inner')
                    ->findAll();
    }
}
