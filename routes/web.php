<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\HomeController;


Route::get('/', [HomeController::class, 'landingPage'])->name('landing');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{id}', [PengumumanController::class, 'show'])->name('pengumuman.show');

Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');


Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');

Auth::routes();


Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

 
    Route::middleware(['role:admin'])->prefix('admin')->as('admin.')->group(function () {
        Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
        
    
        Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
        Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
        Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
        Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
        Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');

        Route::resource('berita', BeritaController::class)->except(['index', 'show']);
        Route::resource('pengumuman', PengumumanController::class)->except(['index', 'show']);
        Route::resource('galeri', GaleriController::class)->except(['index', 'show']);
        Route::resource('profil', ProfilController::class)->except(['index', 'show']);
        Route::resource('kontak', KontakController::class)->except(['index', 'show']);
        Route::get('/pengumuman/{id}/file', [PengumumanController::class, 'file'])
        ->name('pengumuman.file');

        
     
        Route::post('/struktur', [ProfilController::class, 'storeStruktur'])->name('struktur.store');
        Route::delete('/struktur/{id}', [ProfilController::class, 'destroyStruktur'])->name('struktur.destroy');
    });
});
