<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonaturController;
use App\Http\Controllers\DonasiBarangController;
use App\Http\Controllers\PeduliPantiController;
use App\Http\Controllers\AuthController;

Route::get('/register', [AuthController::class, 'register'])
    ->name('register');


Route::post('/register', [AuthController::class, 'store'])
    ->name('register.store');


Route::get('/login', [AuthController::class, 'login'])
    ->name('login');


Route::post('/login', [AuthController::class, 'authenticate'])
    ->name('login.process');


Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

Route::get('/', function () {
    return redirect()->route('register');
});

Route::get('/pedulipanti', [PeduliPantiController::class, 'index'])
    ->name('pedulipanti.show');


Route::resource('donatur', DonaturController::class);
Route::resource('donasi-barangs', DonasiBarangController::class);
