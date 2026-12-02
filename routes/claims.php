<?php

use App\Http\Controllers\AdminClaimController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\HandoverController;
use Illuminate\Support\Facades\Route;

// Pengajuan klaim barang
Route::get('/barang/{item}/klaim', [ClaimController::class, 'create']);
Route::post('/barang/{item}/klaim', [ClaimController::class, 'store']);

Route::middleware('admin')->group(function () {
    // Daftar pengajuan klaim
    Route::get('/admin/daftar-klaim', [AdminClaimController::class, 'index']);

    // Setujui atau tolak klaim
    Route::patch('/admin/klaim/{claim}/status', [AdminClaimController::class, 'updateStatus']);

    // Serah terima barang
    Route::get('/admin/barang/{item}/serah-terima', [HandoverController::class, 'create']);
    Route::post('/admin/barang/{item}/serah-terima', [HandoverController::class, 'store']);

    // Riwayat dan foto bukti serah terima
    Route::get('/admin/riwayat-serah-terima', [HandoverController::class, 'index']);
    Route::get('/admin/barang/{item}/foto-serah-terima', [HandoverController::class, 'showPhoto']);
});
