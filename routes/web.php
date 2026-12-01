<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\Auth\LoginController;

// Route Login
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Route Buku (harus login)
Route::middleware('auth')->group(function () {

    Route::get('/buku', [BukuController::class, 'index'])
        ->name('buku.index');

    // Route khusus admin untuk mengelola buku
    Route::middleware('can:kelola-buku')->group(function () {
        Route::resource('buku', BukuController::class)
            ->except(['index', 'show']);
    });

});