<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DiaryController;

// Root route
Route::redirect('/', '/barang');

// Taruh custom route DULU
Route::post('/barang/{id}/progress', [BarangController::class, 'updateProgress'])
    ->name('barang.progress');

// Baru resource
Route::resource('barang', BarangController::class);
Route::resource('diary', DiaryController::class);
