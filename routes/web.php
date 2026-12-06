<?php

use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MencobaController;
use App\Http\Controllers\PenyakitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GoogleController;

Auth::routes([
    'register' => false,
    'reset'    => false,
]);

Route::redirect('/', '/login');

Route::middleware('auth')->group(function () {
    Route::get('/buku/search', [BukuController::class, 'search'])->name('buku.search');
    Route::resource('buku', BukuController::class)->only('index');

    Route::get('/list-buku', [BukuController::class, 'listBuku'])->name('list.buku');
    Route::get('/detail-buku/{title}', [BukuController::class, 'galbuku'])->name('galeri.buku');

    Route::get('/penyakit', [PenyakitController::class, 'index']);

    Route::middleware('admin')->group(function () {
        Route::resource('buku', BukuController::class)->except(['index', 'show']);
        Route::resource('users', UserController::class)->except('show');
        Route::resource('gallery', GalleryController::class);
    });
});

Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

// Tandai notifikasi sudah dibaca (opsional, untuk tugas 4)
Route::middleware('auth')->post('/notifikasi/baca-semua', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
})->name('notifikasi.baca');

Route::get('/trying', [MencobaController::class, 'boomesport']);