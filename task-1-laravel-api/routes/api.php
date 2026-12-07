<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\EntidadController;

Route::get('/entidades', [EntidadController::class, 'index']);
Route::get('/entidades/{id}', [EntidadController::class, 'show']);
Route::post('/entidades', [EntidadController::class, 'store']);
Route::put('/entidades/{id}', [EntidadController::class, 'update']);
Route::delete('/entidades/{id}', [EntidadController::class, 'destroy']);
