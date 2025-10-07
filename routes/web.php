<?php

use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

// La ruta principal ahora apunta a la vista 'inicio.inicio'
// que es el archivo 'inicio.blade.php' dentro de la carpeta 'inicio'.
Route::get('/inicio', function () {
    return view('inicio.inicio');
    })->name('inicio.inicio');


Route::resource('productos', ProductoController::class);

// La ruta /inicio debe apuntar a la misma vista que la ruta principal.
Route::get('/', function () {
    return view('inicio.inicio');
});