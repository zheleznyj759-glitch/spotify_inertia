<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TrackController;

Route::inertia('/', 'Home')->name('home');
Route::inertia('/profile', 'Profile')->name('profile');

Route::inertia('/auth/register', 'Auth/Register')->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::inertia('/auth/login', 'Auth/Login')->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/tracks', [TrackController::class, 'index']);