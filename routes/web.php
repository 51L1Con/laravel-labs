<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/contacts', [LandingController::class, 'index'])->name('landing.index');
Route::post('/contacts', [LandingController::class, 'submit'])->name('landing.submit');
