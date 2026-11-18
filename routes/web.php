<?php

use App\Http\Controllers\PersonajeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/personajes')->name('home');

Route::post('personajes/importar', [PersonajeController::class, 'importar'])->name('personajes.importar');

Route::resource('personajes', PersonajeController::class)->except(['show']);
