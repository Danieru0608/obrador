<?php

use App\Http\Controllers\CatalogoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TemaController;

Route::get('/', [CatalogoController::class, 'index'])->name('catalogo');

// Rutas provisionales para que el layout y el catálogo no fallen (se sustituirán en fases 4, 5 y 6)
Route::get('/tema/{valor}', [TemaController::class, 'cambiar'])->name('tema');
Route::get('/carrito', fn () => 'Carrito (pendiente)')->name('carrito');
Route::post('/carrito/anadir', fn () => back())->name('carrito.anadir');
Route::get('/login', fn () => 'Login (pendiente)')->name('login');
Route::get('/cuenta', fn () => 'Cuenta (pendiente)')->name('cuenta');
Route::post('/logout', fn () => back())->name('logout');
Route::get('/admin', fn () => 'Admin (pendiente)')->name('admin.panel');