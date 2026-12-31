<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', fn() =>redirect()->route('login'));

Route::middleware('guest')->group(function(){
    Route::get('/login',[AuthController::class,'showLogin'])->name('login');
    Route::post('/login',[AuthController::class,'login']);
    Route::get('/register',[AuthController::class,'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout',[AuthController::class,'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth','role:admin'])->prefix('admin')->group(function(){
    Route::get('/dashboard', fn() => 'Dashboard Perusahaan')->name('admin.dashboard');
});

Route::middleware(['auth','role:perusahaan'])->prefix('perusahaan')->group(function(){
    Route::get('/dashboard',fn()=> 'Dashboard perusahaan')->name('perusahaan.dasboard');
});

Route::middleware(['auth','role:pelamar'])->group(function(){
    Route::get('/lowongan',fn() =>'Daftar lowongan pelamar')->name('lowongan.index');
});
