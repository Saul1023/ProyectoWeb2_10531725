<?php
use App\Controllers\HomeController;
use App\Controllers\ProductoController;
use App\Router;
$router = new Router();
$router->get('/', HomeController::class,'index');
$router->get('/dashboard', HomeController::class, 'dashboard');
//Rutas para manejar productos
$router->get('/producto/',ProductoController::class, 'index');
$router->get('/producto/create',ProductoController::class, 'create');
$router->post('/producto/save',ProductoController::class, 'save');
$router->post('/producto/delete',ProductoController::class, 'delete');
$router->post('/producto/edit',ProductoController::class, 'edit');
$router->get('/producto/search', ProductoController::class, 'search');

$router->dispatch();