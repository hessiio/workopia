<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;

// Route::inertia('/', 'Welcome')->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::inertia('dashboard', 'Dashboard')->name('dashboard');
// });

Route::get('/', [HomeController::class, 'index']);
Route::resource('jobs', JobController::class);

require __DIR__ . '/settings.php';
