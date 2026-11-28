<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/admin.php';   // Arya
require __DIR__.'/items.php';   // Devin
require __DIR__.'/claims.php';  // Ilham