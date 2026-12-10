<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* Esto crea una ruta para cada acción */
Route::resource('posts', PostController::class);
