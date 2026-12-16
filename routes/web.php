<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AplikasiMobileController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman Frontend Publik (dapat diakses tanpa login)
Route::get('/', [AplikasiMobileController::class, 'publicIndex'])->name('home');
Route::get('/about', [AplikasiMobileController::class, 'publicAbout'])->name('about');
Route::get('/contact', [AplikasiMobileController::class, 'publicContact'])->name('contact');

// Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman Backend Pengelolaan Data (hanya dapat diakses setelah login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/projects', [AplikasiMobileController::class, 'projects'])->name('projects');
    Route::get('/users', [AdminController::class, 'index'])->name('admin.users.index');
    Route::post('/users', [AdminController::class, 'store'])->name('admin.users.store');
    Route::put('/users/{user}', [AdminController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('admin.users.destroy');
    Route::get('/aplikasi/export-pdf', [AplikasiMobileController::class, 'exportPdf'])->name('aplikasi.export-pdf');
    Route::resource('aplikasi', AplikasiMobileController::class)->except(['show']);
});
