<?php

namespace App\Models;

use CodeIgniter\Model;

class RolesOrganizadorModel extends Model
{
    protected $table            = 'RolesOrganizador';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['id','nombre'];
  
    
}
