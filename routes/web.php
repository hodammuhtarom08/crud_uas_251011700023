<?php

use App\Http\Controllers\AplikasiMobileController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman Frontend Publik (dapat diakses tanpa login)
Route::get('/', [AplikasiMobileController::class, 'publicIndex'])->name('home');
Route::get('/projects', [AplikasiMobileController::class, 'publicProjects'])->name('projects');
Route::get('/about', [AplikasiMobileController::class, 'publicAbout'])->name('about');
Route::get('/contact', [AplikasiMobileController::class, 'publicContact'])->name('contact');

// Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman Backend Pengelolaan Data (hanya dapat diakses setelah login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/aplikasi/export-pdf', [AplikasiMobileController::class, 'exportPdf'])->name('aplikasi.export-pdf');
    Route::resource('aplikasi', AplikasiMobileController::class)->except(['show']);
});
