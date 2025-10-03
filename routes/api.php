<?php

use Illuminate\Http\Request;
use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Route;
Use App\Http\Controllers\PersonaController;
use App\Http\Controllers\InformeController;


Route::get('/Listado', [PersonaController::class,'index']);
Route::get('/Persona/{cedula}', [PersonaController::class,'show']);
Route::post('/Usuarios', [PersonaController::class,'store']);
Route::delete('/EliminarUsuario/{cedula}', [PersonaController::class,'destroy']);
Route::put('/ActualizarUsuario/{cedula}', [PersonaController::class,'update']);
Route::patch('/ActualizarUsuario/{cedula}', [PersonaController::class,'updateparcial']);


Route::get('/ListadoV', [VehiculoController::class,'indexv']);
Route::get('/Vehiculos/{placa}', [VehiculoController::class,'showv']);
Route::post('/RegistrarVehiculos', [VehiculoController::class,'storev']);
Route::delete('/EliminarVehiculos/{placa}', [VehiculoController::class,'destroyv']);
Route::put('/ActualizarVehiculos/{placa}', [VehiculoController::class,'updatev']);
Route::patch('/ActualizarVehiculos/{placa}', [VehiculoController::class,'updateparcialv']);

Route::get('/informe/{placa}', [InformeController::class,'informe']);