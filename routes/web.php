<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

Route::get('/',[ProductController::class,'principal'])->name('principal');
Route::get('/productos',[ProductController::class,'index'])->name('productos.compras');
Route::post('/productos/agregarcarrito', [ProductController::class, 'agregarcarrito'])->name('productos.agregarcarrito');
Route::post('/productos/eliminar-carrito', [ProductController::class, 'eliminarCarrito'])->name('productos.eliminarCarrito');
Route::get('/productos/carrito', [ProductController::class, 'carrito'])->name('productos.carrito');
Route::get('/productos/{id}', [ProductController::class, 'show'])->name('productos.prendas');

Route::get('/login', [UserController::class, 'index'])->name('login');
Route::get('/login/registro', [UserController::class, 'registro'])->name('login.registro');
Route::post('/login/registar', [UserController::class, 'registrar'])->name('login.registrar');
Route::post('/login/logear', [UserController::class, 'logear'])->name('login.logear');
Route::get('login/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
Route::post('/login/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/admin',[AdminController::class,'index'])
    ->middleware('auth')->name('admin.index');
Route::get('/admin/{id}',[AdminController::class,'show'])->name('admin.show'); 


