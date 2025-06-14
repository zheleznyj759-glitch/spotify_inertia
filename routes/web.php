<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::inertia('/', 'Home')->name('home');

Route::inertia('/auth/register', 'Auth/Register')->name('register');
Route::inertia('/auth/login', 'Auth/Login')->name('login');