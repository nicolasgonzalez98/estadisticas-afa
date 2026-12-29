<?php

use App\Http\Controllers\ArbitroController;
use App\Http\Controllers\BuscadorController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\CopaController;
use App\Http\Controllers\EstadioController;
use App\Http\Controllers\FuenteController;
use App\Http\Controllers\GoleadorController;
use App\Http\Controllers\JugadorController;
use App\Http\Controllers\PartidoController;
use App\Http\Controllers\PortadaController;
use App\Http\Controllers\RivalController;
use App\Http\Controllers\StyleGuideController;
use App\Http\Middleware\SoloEnDesarrollo;
use Illuminate\Support\Facades\Route;

Route::get('/', PortadaController::class)->name('home');

/*
 * Los partidos (chunk 1.3). `/partidos/{año}` en plural y `/partido/{slug}` en singular, como en
 * Archivo Quemero: el plural es el listado y el singular la ficha. La categoría va como filtro
 * (`?categoria=sub-20`), no en la ruta (docs/mapa-del-sitio.md).
 */
Route::get('/partidos', [PartidoController::class, 'index'])->name('partidos.index');
Route::get('/partidos/{anio}', [PartidoController::class, 'anio'])->whereNumber('anio')->name('partidos.anio');
Route::get('/partido/{slug}', [PartidoController::class, 'show'])->name('partidos.show');

// Las fichas (chunk 1.5): la de jugador, con el diseño que eligió Nico el 2026-12-28.
Route::get('/jugadores', [JugadorController::class, 'index'])->name('jugadores.index');
Route::get('/jugador/{slug}', [JugadorController::class, 'show'])->name('jugadores.show');
Route::get('/clubes', [ClubController::class, 'index'])->name('clubes.index');
Route::get('/club/{slug}', [ClubController::class, 'show'])->name('clubes.show');
Route::get('/records', [RecordController::class, 'index'])->name('records.index');
Route::get('/records/racha/{ranking}/{partido}', [RecordController::class, 'racha'])->name('records.racha');
Route::get('/rivales', [RivalController::class, 'index'])->name('rivales.index');
Route::get('/rival/{slug}', [RivalController::class, 'show'])->name('rivales.show');
Route::get('/copas', [CopaController::class, 'index'])->name('copas.index');
Route::get('/copa/{competencia}', [CopaController::class, 'competencia'])->name('copas.competencia');
Route::get('/copa/{competencia}/{anio}', [CopaController::class, 'edicion'])->whereNumber('anio')->name('copas.edicion');
Route::get('/goleadores', [GoleadorController::class, 'index'])->name('goleadores.index');
Route::get('/arbitros', [ArbitroController::class, 'index'])->name('arbitros.index');
Route::get('/arbitro/{slug}', [ArbitroController::class, 'show'])->name('arbitros.show');
Route::get('/estadios', [EstadioController::class, 'index'])->name('estadios.index');
Route::get('/estadio/{slug}', [EstadioController::class, 'show'])->name('estadios.show');
Route::get('/fuentes', [FuenteController::class, 'index'])->name('fuentes.index');
Route::get('/buscar', [BuscadorController::class, 'index'])->name('buscar');
Route::get('/buscar/sugerencias', [BuscadorController::class, 'sugerencias'])->name('buscar.sugerencias');

// El Design System: página de trabajo, en producción da 404 (como en Archivo Quemero).
Route::get('/estilo', [StyleGuideController::class, 'show'])->name('styleguide')->middleware(SoloEnDesarrollo::class);
