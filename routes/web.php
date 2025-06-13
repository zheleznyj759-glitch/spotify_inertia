<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route::get('/', function () {
//     return Inertia::render('Home')->name('home');
// });

Route::inertia('/', 'Home', ['user' => 'Auriel James'])->name('home');

Route::inertia('/about', 'About', ['user' => 'Auriel James'])->name('about');