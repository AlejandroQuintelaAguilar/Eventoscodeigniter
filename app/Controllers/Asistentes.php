<?php

namespace App\Controllers;

use App\Models\EventosModel;
use App\Models\AsistentesModel;
use App\Controllers\BaseController;


use CodeIgniter\HTTP\ResponseInterface;

class Asistentes extends BaseController
{
     public  function index() {
  
            $Asistentesmodel=new AsistentesModel();
           return view('Asistentes/index',[
           
           
            'Asistentes'=>$Asistentesmodel->getAsistentes()
           ]);

        }
public function new(){
   $Asistentesmodel=new AsistentesModel();
            $Eventosmodel=new EventosModel();
echo view('Asistentes/new',[

 'Eventos'=>$Eventosmodel->findAll()



]);


}
public function create(){
$Asistentesmodel=new AsistentesModel();
$Asistentesmodel->insert([
    'nombre'=>$this->request->getPost('nombre'),
    'contacto'=>$this->request->getPost('contacto'),
    'evento_id'=>$this->request->getPost('evento_id'),
     
]);
return redirect()->to('Asistentes');
}

public function edit($id){
$Asistentesmodel=new AsistentesModel();
$Eventosmodel=new EventosModel();
echo view('Asistentes/edit',[
    'Eventos'=> $Eventosmodel ->findAll(),
'Asistentes'=>$Asistentesmodel->find($id)


]);


}
public function update($id){

$Asistentesmodel=new AsistentesModel();

$Asistentesmodel->update($id,[

'nombre'=>$this->request->getPost('nombre'),
    'contacto'=>$this->request->getPost('contacto'),
    'evento_id'=>$this->request->getPost('evento_id'),
    

]);


return redirect()->to('Asistentes');





}
public function delete($id){
$Asistentesmodel=new AsistentesModel();

$Asistentesmodel->delete($id);
return redirect()->back();
}
}
