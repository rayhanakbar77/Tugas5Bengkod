<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

//Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::resource('polis', App\Http\Controllers\PoliController::class);
    Route::resource('dokter', App\Http\Controllers\DokterController::class);
    Route::resource('pasien', App\Http\Controllers\PasienController::class);
});

//Dokter
Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::get('/dashboard', function () {
        return view('dokter.dashboard');
    })->name('dokter.dashboard');
    Route::resource('jadwal-periksa', App\Http\Controllers\Dokter\JadwalPeriksaController::class);
});

//Pasien
use App\Http\Controllers\Pasien\PoliController as PasienPoliController;

Route::middleware(['auth','role:pasien'])->prefix('/pasien')->group( function() {
    Route::get('/dashboard', function(){
        return view('pasien.dashboard');
    })->name('pasien.dashboard');

    Route::get('/daftar', [PasienPoliController::class,'get'])->name('pasien.daftar');
    Route::post('/daftar', [PasienPoliController::class,'submit'])->name('pasien.daftar.submit');
});

