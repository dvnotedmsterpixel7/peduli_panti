<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonaturController;
use App\Http\Controllers\DonasiBarangController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return redirect()->route('donatur.index');
});

Route::resource('donatur', DonaturController::class);
Route::resource('donasi-barangs', DonasiBarangController::class);
