<?php

namespace App\Models;

use CodeIgniter\Model;

class AsistentesModel extends Model
{
    protected $table            = 'asistentes';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['id','evento_id','nombre','contacto'];

  public function getAsistentes()
    {
        return $this->select('Asistentes.*,Eventos.nombre as Evento_nombre')
                    ->join('Eventos', 'Eventos.id = Asistentes.evento_id', 'inner') 
            
                    ->findAll();
    }
  
}
