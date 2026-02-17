<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\RedController;
use App\Http\Controllers\NodoController;
use App\Http\Controllers\CpeController;
use App\Http\Controllers\TicketController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas con versionado
Route::prefix('api/v1')->group(function () {

    // Recursos
    Route::resource('tests', TestController::class);
    Route::resource('redes', RedController::class);
    Route::resource('nodos', NodoController::class);
    Route::resource('cpes', CpeController::class);
    Route::resource('tickets', TicketController::class);

});
