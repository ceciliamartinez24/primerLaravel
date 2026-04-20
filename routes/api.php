<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/* eloquent orm: toma los modelo y desde la clase php graba el dato directamente en la tabla
de estas dos maneras puedo armar un registro

opcion 1
$product= Product::create([
espera un array

])

opcion2

*/

