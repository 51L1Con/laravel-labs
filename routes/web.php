<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\TrackerController;
use App\Http\Controllers\CabinetController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/contacts', [LandingController::class, 'index'])->name('landing.index');
Route::post('/contacts', [LandingController::class, 'submit'])->name('landing.submit');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/cabinet', [CabinetController::class, 'index'])->name('cabinet.index');
    Route::get('/parts/create', [PartController::class, 'create'])->name('parts.create');
    Route::post('/parts', [PartController::class, 'store'])->name('parts.store');
    Route::get('/parts/{part}/edit', [PartController::class, 'edit'])->name('parts.edit');
    Route::put('/parts/{part}', [PartController::class, 'update'])->name('parts.update');
    Route::delete('/parts/{part}', [PartController::class, 'destroy'])->name('parts.destroy');
    Route::get('/tracker', [TrackerController::class, 'index'])->name('tracker.index');
});

Route::get('/parts', [PartController::class, 'index'])->name('parts.index');
Route::get('/parts/{part}', [PartController::class, 'show'])->name('parts.show');

Route::get('/phpinfo', function () {
    phpinfo();
});
