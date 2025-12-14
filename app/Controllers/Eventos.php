<?php

namespace App\Controllers;
use App\Models\LugaresModel;
use App\Models\EventosModel;
use App\Models\RolesOrganizadorModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Eventos extends BaseController
{
    public  function index() {
  
            $Eventosmodel=new EventosModel();    
         
           return view('Eventos/index',[
            'Eventos'=>$Eventosmodel->findAll(),
           
            'LugaresOrganizadores'=>$Eventosmodel->getLugaresOrganizadores()
           ]);

        }
public function new(){
   $Lugaresmodel=new LugaresModel();
            $RolesOrganizadormodel=new RolesOrganizadorModel();
echo view('Eventos/new',[
 'RolesOrganizador'=>$RolesOrganizadormodel->findAll(),
 'Lugares'=>$Lugaresmodel->findAll()



]);


}
public function create(){
$Eventosmodel=new EventosModel();
$Eventosmodel->insert([
    'nombre'=>$this->request->getPost('nombre'),
    'fecha'=>$this->request->getPost('fecha'),
    'lugar_id'=>$this->request->getPost('lugar_id'),
     'organizador_id'=>$this->request->getPost('organizador_id')
]);
return redirect()->to('Eventos');
}

public function edit($id){
$Lugaresmodel=new LugaresModel();
$RolesOrganizadormodel=new RolesOrganizadorModel();
$Eventosmodel=new EventosModel();
echo view('Eventos/edit',[
    'Eventos'=> $Eventosmodel ->find($id),
    'RolesOrganizador'=>$RolesOrganizadormodel->findAll(),
    'Lugares'=>$Lugaresmodel->findAll   ()


]);


}
public function update($id){

$Eventosmodel=new EventosModel();

$Eventosmodel->update($id,[

'nombre'=>$this->request->getPost('nombre'),
    'fecha'=>$this->request->getPost('fecha'),
    'lugar_id'=>$this->request->getPost('lugar_id'),
    'organizador_id'=>$this->request->getPost('organizador_id')

]);


return redirect()->to('Eventos');





}
public function delete($id){
$Eventosmodel=new EventosModel();

$Eventosmodel->delete($id);
return redirect()->back();
}
}
