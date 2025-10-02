<?php

use App\Http\Controllers\EskulController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/profilsekolah', function () {
    return view('profilsekolah');
});
Route::get('/eskul', [EskulController::class, 'eskul']);

Route::get('/galeri', function () {
    return view('galeri');
});
