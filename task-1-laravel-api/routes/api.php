<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/entidades', [TaskController::class, 'index']);
Route::get('/entidades/{id}', [TaskController::class, 'show']);
Route::post('/entidades', [TaskController::class, 'store']);
Route::put('/entidades/{id}', [TaskController::class, 'update']);
Route::delete('/entidades/{id}', [TaskController::class, 'destroy']);
