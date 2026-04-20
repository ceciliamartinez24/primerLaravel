<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
//request inyeccion de dependencia, traee mucha info
//dd () va a mostrar lo que sea que le pongamos en el parenresis