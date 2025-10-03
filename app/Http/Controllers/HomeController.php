<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function inicio(){
        return view("home");
    }
    public function user(){
        return view("user.registro");
    }
    public function vehiculos(){
        return view("user.vehiculo");
    }
     public function informe(){
        return view("user.informe");
    }
        public function infplaca(){
        return view("user.infplaca");
    }
           public function buscarplaca(){
        return view("user.buscarplaca");
    }
           public function buscarcedula(){
        return view("user.buscarcedula");
    }
          public function listadousuarios(){
        return view("user.listadousuarios");
    }
        public function listadovehiculos(){
        return view("user.listadovehiculos");
    }
    
}
 


