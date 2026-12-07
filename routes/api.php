<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TareaController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('/guardar-estado', [TareaController::class, 'guardarEstado']);
Route::get('/obtener-estado/{state_id}', [TareaController::class, 'obtenerEstado']);
Route::get('/todos-estados', [TareaController::class, 'obtenerTodosEstados']);