<?php

namespace App\Controllers;
use App\Models\RolesOrganizadorModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class RolesOrganizador extends BaseController
{
   public  function index() {
  
            $RolesOrganizador=new RolesOrganizadorModel();    

           return view('RolesOrganizador/index',[
            'RolesOrganizador'=>$RolesOrganizador->findAll(),
           ]);

        }
public function new(){

echo view('RolesOrganizador/new');


}
public function create(){
$RolesOrganizador=new RolesOrganizadorMOdel();
$RolesOrganizador->insert([
    'nombre'=>$this->request->getPost('nombre'),
    

]);
return redirect()->to('RolesOrganizador');
}

public function edit($id){
$RolesOrganizador=new RolesOrganizadorModel();
echo view('RolesOrganizador/edit',[
    'RolesOrganizador'=> $RolesOrganizador ->find($id)


]);


}
public function update($id){

$RolesOrganizador=new RolesOrganizadorModel();

$RolesOrganizador->update($id,[

'nombre'=>$this->request->getPost('nombre'),
    'direccion'=>$this->request->getPost('direccion'),



]);


return redirect()->to('RolesOrganizador');





}
public function delete($id){
$RolesOrganizador=new RolesOrganizadorModel();

$RolesOrganizador->delete($id);
return redirect()->back();
}
}
