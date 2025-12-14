<?php

namespace App\Models;

use CodeIgniter\Model;

class LugaresModel extends Model
{
    protected $table  = 'lugares';
    protected $primaryKey='id';
    protected $allowedFields=['nombre','direccion'];
    
}
