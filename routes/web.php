<?php

use App\Http\Controllers\LatihanController;
use Illuminate\Support\Facades\Route;

// Route untuk halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Route untuk latihan
Route::get('/latihan', [LatihanController::class, 'index']);

// Atau jika ingin halaman latihan sebagai halaman utama:
// Route::get('/', [LatihanController::class, 'index']);