<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideojuegoDGRController;
use App\Http\Controllers\EstadisticasDGRController;

Route::prefix('videojuegos')->group(function () {

    Route::get('/', [VideojuegoDGRController::class, 'index']);

    Route::get('/plataformas', [VideojuegoDGRController::class, 'plataformas']);

    Route::get('/{id}', [VideojuegoDGRController::class, 'show']);


});

Route::get('/estadisticas', EstadisticasDGRController::class)->middleware('auth');
