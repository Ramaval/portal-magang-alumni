<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LowonganController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'perusahaan' => redirect()->route('perusahaan.dashboard'),
            default => redirect()->route('lowongan.index'),
        };
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', fn () => 'Dashboard Admin')->name('admin.dashboard');
});

Route::middleware(['auth', 'role:perusahaan'])->prefix('perusahaan')->group(function () {
    Route::get('/dashboard', fn () => 'Dashboard Perusahaan')->name('perusahaan.dashboard');
});

Route::middleware('auth')->group(function () {
    Route::resource('lowongan', LowonganController::class)
        ->except(['index', 'show'])
        ->parameters(['lowongan' => 'id'])
        ->middleware('can:manage-lowongan');

    Route::resource('lowongan', LowonganController::class)
        ->only(['index', 'show'])
        ->parameters(['lowongan' => 'id']);
});
