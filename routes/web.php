<?php

use App\Http\Controllers\StyleGuideController;
use App\Http\Middleware\SoloEnDesarrollo;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

// El Design System: página de trabajo, en producción da 404 (como en Archivo Quemero).
Route::get('/estilo', [StyleGuideController::class, 'show'])->name('styleguide')->middleware(SoloEnDesarrollo::class);
