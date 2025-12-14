<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Asistentes extends Migration
{
   public function up()
    {
        $this->forge->addField([
            'id'=>[

                'type'=>'INT',
                'constraint'=>'5',
                'unsigned'=>true,
                'auto_increment'=>true
            ],

             'nombre'=>[
                'type'=>'VARCHAR',
                'constraint'=>'255'
               
            ],
            'contacto'=>[
                'type'=>'text',

            ],
            'evento_id'=>[

                'type'=>'INT',
                'constraint'=>'5',
                'unsigned'=>true,
                
            ]
           

        ]);
         $this->forge->addKey('id',TRUE);
         $this->forge->addForeignKey('evento_id','Eventos','id','CASCADE','RESTRICT');
  
        $this->forge->createTable('Asistentes');
    }

    public function down()
    {
        $this->forge->droptable('Asistentes');
    }
}
