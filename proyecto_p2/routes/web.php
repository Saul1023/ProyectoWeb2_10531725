<?php

use App\Livewire\CrearVenta;
use App\Livewire\Productos;
use App\Livewire\VentasMes;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/productos', Productos::class)->name('productos');
    Route::get('/ventas-mes',VentasMes::class)->name('ventas-mes');
    Route::get('/crear-venta',CrearVenta::class)->name('crear-venta');
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
