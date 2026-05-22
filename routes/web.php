<?php

// IMPORTAR RUTAS DE LARAVEL
use Illuminate\Support\Facades\Route;

// IMPORTAR CONTROLADORES
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\DuenoController;
use App\Http\Controllers\CitaController;


// RUTA PRINCIPAL DEL SISTEMA
Route::get('/', function () {

    // MOSTRAR DASHBOARD
    return view('dashboard');
});


// CRUD DE MASCOTAS
Route::resource('mascotas', MascotaController::class);


// CRUD DE DUEÑOS
Route::resource('duenos', DuenoController::class);


// CRUD DE CITAS
Route::resource('citas', CitaController::class);