<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index (){
    $nombre="Manuel";
    $numero=rand(1,100);
    // return "<h1>Estoy en la main</h1>" - es lo mismo que lo de abajo
    return view("main",["nombre"=>$nombre,"numero"=>$numero]);
}

}
