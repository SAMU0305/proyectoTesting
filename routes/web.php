<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return view('index');
});

Route::get('/registro', function () {
    return view('registro');
})->name('registro');

Route::get('/busqueda', function () {
    return view('busqueda');
})->name('busqueda');


Route::get('/usuarios/check/{rut}', [UsuarioController::class, 'checkRut']);
Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
Route::get('/usuarios/buscar', [UsuarioController::class, 'buscar'])->name('usuario.buscar');
