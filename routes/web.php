<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlatoController;

Route::get('/', function () {
    return redirect()->route('platos.index');
});

Route::get('/platos', [PlatoController::class, 'index'])->name('platos.index');
Route::get('/platos/create', [PlatoController::class, 'create'])->name('platos.create');
Route::post('/platos', [PlatoController::class, 'store'])->name('platos.store');

