<?php

use App\Http\Controllers\AdminClaimController;
use App\Http\Controllers\ClaimController;
use Illuminate\Support\Facades\Route;

// Pengajuan klaim barang
Route::get('/barang/{item}/klaim', [ClaimController::class, 'create']);
Route::post('/barang/{item}/klaim', [ClaimController::class, 'store']);

Route::middleware('admin')->group(function () {
    // Daftar pengajuan klaim
    Route::get('/admin/daftar-klaim', [AdminClaimController::class, 'index']);

    // Setujui atau tolak klaim
    Route::patch('/admin/klaim/{claim}/status', [AdminClaimController::class, 'updateStatus']);
});
