<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Lugares extends Migration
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
             'direccion'=>[
                'type'=>'TEXT'
               
            ]

        ]);
         $this->forge->addKey('id',TRUE);
        $this->forge->createTable('Lugares');
    }

    public function down()
    {
        $this->forge->droptable('Lugares');
    }
}
