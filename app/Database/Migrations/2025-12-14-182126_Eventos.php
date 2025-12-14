<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Eventos extends Migration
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
            'fecha'=>[
                'type'=>'text',

            ],
            'lugar_id'=>[

                'type'=>'INT',
                'constraint'=>'5',
                'unsigned'=>true,
                
            ],'organizador_id'=>[

                'type'=>'INT',
                'constraint'=>'5',
                'unsigned'=>true,
                
            ],
           

        ]);
         $this->forge->addKey('id',TRUE);
         $this->forge->addForeignKey('lugar_id','lugares','id','CASCADE','RESTRICT');
         $this->forge->addForeignKey('organizador_id','rolesorganizador','id','CASCADE','RESTRICT');
        $this->forge->createTable('Eventos');
    }

    public function down()
    {
        $this->forge->droptable('Eventos');
    }
}
