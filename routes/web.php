<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::inertia('/', 'Home')->name('home');

Route::inertia('/auth/register', 'Auth/Register');
Route::inertia('/auth/signin', 'Auth/Login');