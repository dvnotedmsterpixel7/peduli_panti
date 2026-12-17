<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonaturController;
use App\Http\Controllers\DonasiBarangController;
use App\Http\Controllers\PeduliPantiController;
use App\Http\Controllers\KebutuhanPantiController;

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    return Auth::user()->role === 'admin'
        ? redirect()->route('donatur.index')
        : redirect()->route('dashboard');
});

// Guest (Belum Login)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// AREA USER & ADMIN (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    // Aksi kirim donasi dari dashboard
    Route::post('/donasi-uang', [PeduliPantiController::class, 'store'])->name('donasi-uang.store');
    Route::post('/donasi-barangs', [DonasiBarangController::class, 'store'])->name('donasi-barangs.store');
});

// KHUSUS ADMIN
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/pedulipanti', [PeduliPantiController::class, 'index'])->name('pedulipanti.show');
    Route::resource('donatur', DonaturController::class)->except(['show']);
    Route::resource('donasi-barangs', DonasiBarangController::class)->except(['store']);
    Route::resource('kebutuhan-panti', KebutuhanPantiController::class)->except(['show']);
});