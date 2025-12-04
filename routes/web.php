<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\RumahSakitController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DashboardController;


Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('rumah-sakit', RumahSakitController::class);
    Route::get('rumah-sakit/all', [RumahSakitController::class, 'all'])->name('rumah-sakit.all');
    
    Route::resource('pasien', PasienController::class);
    Route::get('pasien/all', [PasienController::class, 'all'])->name('pasien.all');
});

