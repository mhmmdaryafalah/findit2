<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemDetailController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

// Form laporan barang
Route::get('/laporkan-barang', [ItemController::class, 'create']);
Route::post('/laporkan-barang', [ItemController::class, 'store']);

// Pencarian dan detail barang
Route::get('/cari-barang', [SearchController::class, 'index']);
Route::get('/barang/{item}', [ItemDetailController::class, 'show']);