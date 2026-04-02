<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OperacionesController;

/*Route::get('/', function () {
    return view('welcome');
}); */

Route::get('/sumar/{num1}/{num2}', [OperacionesController::class,'sumar']);

Route::get('/restar/{num1}/{num2}', [OperacionesController::class,'restar']);

Route::get('/multiplicar/{num1}/{num2}', [OperacionesController::class,'multiplicar']);

Route::get('/dividir/{num1}/{num2}', [OperacionesController::class,'dividir']);

Route::get('ecuacionCuadratica/{a}/{b}/{c}', [OperacionesController::class,'ecuacionCuadratica']);