<?php

use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

// Form laporan barang
Route::get('/laporkan-barang', [ItemController::class, 'create']);
Route::post('/laporkan-barang', [ItemController::class, 'store']);