<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        
        return view('welcome_message');
    }
    function funcion1(){
        return 'Hola codeigniter';
    }
        
}
