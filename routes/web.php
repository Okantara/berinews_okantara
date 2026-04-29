<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\TulisBeritaController;
use App\Http\Controllers\HomeController;


// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// login halaman admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // KATEGORI (CRUD)
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    // Tag (CRUD)
    Route::get('/tag', [TagController::class, 'index'])->name('tag.index');
    Route::post('/tag', [TagController::class, 'store'])->name('tag.store');
    Route::put('/tag/{id}', [TagController::class, 'update'])->name('tag.update');
    Route::delete('/tag/{id}', [TagController::class, 'destroy'])->name('tag.destroy');

    // Tulis Berita (CREATE)
    Route::get('/tulisberita', [TulisBeritaController::class, 'index'])->name('tulisberita.index');
    Route::post('/tulisberita', [TulisBeritaController::class, 'store'])->name('tulisberita.store');

    // Artikel (View, Edit, Update, Delete)
    Route::get('/news', [BeritaController::class, 'index'])->name('news.index');
    Route::get('/news/{id}/edit', [BeritaController::class, 'edit'])->name('news.edit');
    Route::put('/news/{id}', [BeritaController::class, 'update'])->name('news.update');
    Route::delete('/news/{id}', [BeritaController::class, 'destroy'])->name('news.destroy');

});

// update profil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 

require __DIR__.'/auth.php';
