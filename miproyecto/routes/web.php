<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return view('landing');
});

use App\Http\Controllers\ContactoController;

Route::post('/contacto', [ContactoController::class, 'enviar'])->name('contacto.enviar');
