<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonaturController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return redirect()->route('donatur.index');
});

Route::resource('donatur', DonaturController::class);
Route::get('/tes', function () {
    return ('tes');
});
