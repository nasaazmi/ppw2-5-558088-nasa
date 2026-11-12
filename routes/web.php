<?php

use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MencobaController;
use App\Http\Controllers\PenyakitController;
use App\Http\Controllers\UserController;

Auth::routes([
    'register' => false,
    'reset'    => false,
]);

Route::redirect('/', '/login');

Route::middleware('auth')->group(function () {
    Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');
    Route::resource('buku', BukuController::class)->only('index');

    Route::get('/penyakit', [PenyakitController::class, 'index']);

    Route::middleware('admin')->group(function () {
        Route::resource('buku', BukuController::class)->except(['index', 'show']);
        Route::resource('users', UserController::class)->except('show');
    });
});

Route::get('/trying', [MencobaController::class, 'boomesport']);