<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TrackController;

Route::middleware('auth')->group(function () {
    Route::inertia('/', 'Home')->name('home');
    Route::inertia('/profile', 'Profile')->name('profile');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/tracks', [TrackController::class, 'index']);
});

Route::middleware('guest')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::inertia('/register', 'Auth/Register')->name('register');
        Route::inertia('/login', 'Auth/Login')->name('login');
    });

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});