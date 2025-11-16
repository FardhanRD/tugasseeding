<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// Produk
Route::get('/product', [ProductController::class, 'index']);     // tampil semua produk
Route::get('/product/{id}', [ProductController::class, 'show']); // tampil detail produk

// Kategori
Route::get('/category', [CategoryController::class, 'index']);   // tampil semua kategori

// User
Route::get('/user', [UserController::class, 'index']);           // tampil semua user
