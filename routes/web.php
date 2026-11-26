<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideojuegoICMController;
use App\Http\Controllers\EstadisticasICMController;

Route::get('/', function () {
    return redirect('/videojuegos');
});

Route::prefix('videojuegos')->group(function () {

    Route::get('/', [VideojuegoICMController::class, 'index']);

    Route::get('/plataformas', [VideojuegoICMController::class, 'plataformas']);

    Route::get('/estadisticas', EstadisticasICMController::class)
        ->middleware('auth');

    Route::get('/{id}', [VideojuegoICMController::class, 'show']);

});

Route::get('/login', function () {
    abort(401, 'No estás autenticado');
})->name('login');