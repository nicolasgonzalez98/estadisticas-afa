<?php

use App\Http\Controllers\Api\V1\EditionController;
use App\Http\Controllers\Api\V1\GameController;
use Illuminate\Support\Facades\Route;

/*
 * LA API PÚBLICA, sólo lectura y sin clave (adelanto de la etapa 3 del plan). La consume la sección
 * /seleccion de Archivo Quemero; los campos están en su `docs/api-seleccion.md`. Cambiar el nombre o
 * el sentido de un campo rompe a quien la usa: va en una `v2`.
 */
Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('/games', [GameController::class, 'index'])->name('games.index');
    Route::get('/editions', [EditionController::class, 'index'])->name('editions.index');
});
