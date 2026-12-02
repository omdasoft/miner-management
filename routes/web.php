<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::get('/security', function (Request $request) {
    return response()->view('profile.security');
})->middleware(['auth', 'password.confirm'])->name('security');
