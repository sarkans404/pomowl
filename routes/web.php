<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Dashboard');
})->name('home');

Route::get('/policy', function () {
    return Inertia::render('Policy');
})->name('policy');

Route::get('/terms', function() {
    return Inertia::render('Terms');
})->name('terms');