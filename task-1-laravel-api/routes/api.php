<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\EntidadController;

// Rutas de la API para las Entidades
// Aquí se define qué dirección usa cada acción del controlador

// Muestra todas las entidades
Route::get('/entidades', [EntidadController::class, 'index']);

// Muestra una sola entidad por su id
Route::get('/entidades/{id}', [EntidadController::class, 'show']);

// Crea una nueva entidad
Route::post('/entidades', [EntidadController::class, 'store']);

// Actualiza una entidad que ya existe
Route::put('/entidades/{id}', [EntidadController::class, 'update']);

// Elimina una entidad
Route::delete('/entidades/{id}', [EntidadController::class, 'destroy']);
