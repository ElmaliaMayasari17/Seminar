<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SeminarController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\DashboardController;



Route::resource('kategori', KategoriController::class);

Route::resource('seminar', SeminarController::class);

Route::resource('peserta', PesertaController::class);

Route::resource('pendaftaran', PendaftaranController::class);

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');