<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

// Login admin
Route::get('/admin/login', [AdminController::class, 'showLogin'])
    ->name('login');

Route::post('/admin/login', [AdminController::class, 'login'])
    ->middleware('throttle:5,1');

// Logout admin
Route::post('/admin/logout', [AdminController::class, 'logout'])
    ->middleware('auth');

// Dashboard laporan (khusus admin)
Route::middleware('admin')->group(function () {
    Route::get('/daftar-laporan', [ItemController::class, 'index']);

    // Setujui atau tolak laporan
    Route::patch('/admin/laporan/{item}/status', [ItemController::class, 'updateStatus']);

    // Foto barang untuk admin
    Route::get('/admin/foto/{filename}', [ItemController::class, 'showImage'])
        ->where('filename', '[^/]+');
});