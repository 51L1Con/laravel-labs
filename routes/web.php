<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PartController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/contacts', [LandingController::class, 'index'])->name('landing.index');
Route::post('/contacts', [LandingController::class, 'submit'])->name('landing.submit');

Route::resource('parts', PartController::class);
