<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
Route::get("/", [HomeController::class, "inicio"]);
Route::get("/registro", [HomeController::class, "user"]);
Route::get("/vehiculo", [HomeController::class, "vehiculos"]);
Route::get("/informe", [HomeController::class, "informe"]);
Route::get("/informe/placa", [HomeController::class, "infplaca"]);
Route::get("/informe/buscarplaca", [HomeController::class, "buscarplaca"]);
Route::get("/informe/buscarcedula", [HomeController::class, "buscarcedula"]);
Route::get("/informe/listadousuarios", [HomeController::class, "listadousuarios"]);
Route::get("/informe/listadovehiculos", [HomeController::class, "listadovehiculos"]);