<?php
namespace App\Controllers;
use App\Controller;
use App\Models\Producto;

class HomeController extends Controller{

    public function index(){
        //rescatamos los datos con ayuda del
        //modelo de datos
        $productos = [
            new Producto("Aceite", 85),
            new Producto("Arroz", 180),
            new Producto("Harina", 200),
        ];
        $this->render('index', ['productos' => $productos]);
    }
    public function dashboard(){
        $this->render('dashboard');
    }
}