<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Pustakawan\DashboardController as PustakawanDashboard;
use App\Http\Controllers\Anggota\DashboardController as AnggotaDashboard;

// Guest routes (login)
Route::get('/login', [SocialiteController::class, 'redirectToGoogle'])->name('login');
Route::get('auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [SocialiteController::class, 'handleGoogleCallback']);
Route::post('logout', [SocialiteController::class, 'logout'])->name('logout');

// Home redirect
Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        return redirect()->route("{$role}.dashboard");
    }
    return view('welcome'); // optional landing
})->name('home');


// Admin group
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    // Reports (same as admin but can be separate controller if needed)
});

// Pustakawan group
Route::middleware(['auth', 'role:pustakawan'])->prefix('pustakawan')->name('pustakawan.')->group(function () {
    Route::get('/dashboard', [PustakawanDashboard::class, 'index'])->name('dashboard');
});

// Anggota group
Route::middleware(['auth', 'role:anggota'])->prefix('anggota')->name('anggota.')->group(function () {
    Route::get('/dashboard', [AnggotaDashboard::class, 'index'])->name('dashboard');
});
