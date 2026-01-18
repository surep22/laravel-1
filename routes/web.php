<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Siswa\KategoriController;
use App\Http\Controllers\Siswa\MateriController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [KategoriController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

    Route::get('/kategori/{kategori}', [MateriController::class, 'index'])
        ->name('materi.index');

    Route::get('/materi/{materi}', [MateriController::class, 'show'])
        ->name('materi.show');
});

require __DIR__.'/auth.php';
