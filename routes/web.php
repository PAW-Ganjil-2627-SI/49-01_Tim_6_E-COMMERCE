<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
<<<<<<< Updated upstream
=======
use App\Http\Controllers\KurirController;
>>>>>>> Stashed changes

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// LOGIN DAN REGISTER
// Hanya bisa diakses pengguna yang belum login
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

// HALAMAN YANG MEMBUTUHKAN LOGIN
Route::middleware('auth')->group(function () {

    // CRUD PELANGGAN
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

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

<<<<<<< Updated upstream
=======
Route::resource('kurir', KurirController::class)
    ->except(['show']);

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// LOGIN DAN REGISTER
// Hanya bisa diakses pengguna yang belum login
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

// HALAMAN YANG MEMBUTUHKAN LOGIN
Route::middleware('auth')->group(function () {

    // CRUD PELANGGAN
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

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
>>>>>>> Stashed changes
