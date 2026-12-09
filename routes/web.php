<?php

use App\Http\Controllers\CatalogoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TemaController;
use App\Http\Controllers\CarritoController;

Route::get('/', [CatalogoController::class, 'index'])->name('catalogo');
Route::get('/agotados', [CatalogoController::class, 'agotados'])->name('agotados');

// Rutas provisionales para que el layout y el catálogo no fallen (se sustituirán en fase 6)
Route::get('/tema/{valor}', [TemaController::class, 'cambiar'])->name('tema');
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito');
Route::post('/carrito/anadir', [CarritoController::class, 'anadir'])->name('carrito.anadir');
Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
Route::get('/login', fn () => 'Login (pendiente)')->name('login');
Route::get('/cuenta', fn () => 'Cuenta (pendiente)')->name('cuenta');
Route::post('/logout', fn () => back())->name('logout');
Route::get('/admin', fn () => 'Admin (pendiente)')->name('admin.panel');