<?php
namespace App\Controllers;
use App\Models\LugaresModel;
class Lugares extends BaseController{

   public  function index() {
  
            $Lugaresmodel=new LugaresModel();    

           return view('Lugares/index',[
            'Lugares'=>$Lugaresmodel->findAll(),
           ]);

        }
public function new(){

echo view('Lugares/new');


}
public function create(){
$Lugaresmodel=new LugaresModel();
$Lugaresmodel->insert([
    'nombre'=>$this->request->getPost('nombre'),
    'direccion'=>$this->request->getPost('direccion'),

]);
return redirect()->to('Lugares');
}

public function edit($id){
$Lugaresmodel=new LugaresModel();
echo view('Lugares/edit',[
    'Lugares'=> $Lugaresmodel ->find($id)


]);


}
public function update($id){

$Lugaresmodel=new LugaresModel();

$Lugaresmodel->update($id,[

'nombre'=>$this->request->getPost('nombre'),
    'direccion'=>$this->request->getPost('direccion'),



]);


return redirect()->to('Lugares');





}
public function delete($id){
$Lugaresmodel=new LugaresModel();

$Lugaresmodel->delete($id);
return redirect()->back();
}

}










