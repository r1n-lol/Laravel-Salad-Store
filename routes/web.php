<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;   
use App\Http\Controllers\CartController;      

Route::get('/register',[AuthController::class, 'showRegistrationForm']);
Route::post('/register',[AuthController::class, 'register']);
Route::get('/login',[AuthController::class, 'showLoginForm']);
Route::post('/login',[AuthController::class, 'login']);
Route::get('/logout',[AuthController::class, 'logout'])->name('logout');


Route::get('/',[ProductController::class, 'index'])->name('index');

Route::get('/product/{product}',[ProductController::class, 'show'])->name('products.show');

Route::get('/cart',[CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}',[CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}',[CartController::class, 'update'])->name('cart.update');
Route::post('/cart/delete/{id}',[CartController::class, 'delete'])->name('cart.delete');
