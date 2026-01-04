<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

// langsung menuju login
Route::get('/', function () {
    return redirect()->route('login');
});

//harus login terlebih dahulu
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    //untuk mengelola profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //crud datakas
    Route::resource('kas', KasController::class);

    Route::get('/anggota', [UserController::class, 'index'])->name('anggota.index');
    Route::get('/anggota/{id}/edit', [UserController::class, 'edit'])->name('anggota.edit');
    Route::put('/anggota/{id}', [UserController::class, 'update'])->name('anggota.update');
    Route::delete('/anggota/{id}', [UserController::class, 'destroy'])->name('anggota.destroy');
});

require __DIR__.'/auth.php';
