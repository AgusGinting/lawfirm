<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtikelController;

Route::get('/', [ArtikelController::class, 'index']);
// Route::get('/', function () {
//     return view('landing');
// });

Route::get('/2', function () {
    return view('landing2');
});

