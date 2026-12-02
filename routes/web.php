<?php

use App\Http\Controllers\DestinoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DestinoController::class, 'index'])->name('destinos.index');
Route::get('/destinos/{slug}', [DestinoController::class, 'show'])->name('destinos.show');
Route::get('/contacto', [DestinoController::class, 'contactoForm'])->name('contacto.form');
Route::post('/contacto', [DestinoController::class, 'enviarContacto'])->name('contacto.enviar');