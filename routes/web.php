<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KurirController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('produks.index');
});

// CRUD Kurir
Route::resource('kurir', KurirController::class)
    ->except(['show']);

// CRUD Produk
Route::resource('produks', ProdukController::class);

// API publik
Route::get('/api/produks', function () {
    return response()->json(\App\Models\Produk::all());
});

Route::get('/api/pelanggan', function () {
    return response()->json(\App\Models\Pelanggan::all());
});

Route::get('/api/kurirs', function () {
    return response()->json(\App\Models\Kurir::all());
});

// Login dan Register
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// Halaman yang membutuhkan login
Route::middleware('auth')->group(function () {
    Route::get('/pelanggan', [PelangganController::class, 'index'])
        ->name('pelanggan.index');

    Route::get('/pelanggan/tambah', [PelangganController::class, 'create'])
        ->name('pelanggan.create');

    Route::post('/pelanggan/tambah', [PelangganController::class, 'store'])
        ->name('pelanggan.store');

    Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit'])
        ->name('pelanggan.edit');

    Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update'])
        ->name('pelanggan.update');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
