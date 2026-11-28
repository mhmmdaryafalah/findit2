<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Login admin
Route::get('/admin/login', [AdminController::class, 'showLogin'])
    ->name('login');

Route::post('/admin/login', [AdminController::class, 'login'])
    ->middleware('throttle:5,1');

// Logout admin
Route::post('/admin/logout', [AdminController::class, 'logout'])
    ->middleware('auth');