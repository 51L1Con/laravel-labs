<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\TrackerController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/contacts', [LandingController::class, 'index'])->name('landing.index');
Route::post('/contacts', [LandingController::class, 'submit'])->name('landing.submit');

Route::resource('parts', PartController::class);

Route::get('/tracker', [TrackerController::class, 'index'])->name('tracker.index');
Route::get('/phpinfo', function () {
    phpinfo();
});
