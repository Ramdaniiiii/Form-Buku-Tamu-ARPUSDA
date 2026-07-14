<?php

use App\Http\Controllers\VisitorController;
use Illuminate\Support\Facades\Route;

// Rute untuk Pengunjung (Buku Tamu depan)
Route::get('/', [VisitorController::class, 'index']);
Route::post('/visitor/store', [VisitorController::class, 'store']);

// Rute untuk Admin (Analisis Grafik)
Route::get('/admin/dashboard', [VisitorController::class, 'dashboard']);