<?php

use App\Http\Controllers\AvatarController;
use App\Http\Controllers\MinerController;
use App\Http\Controllers\ProfileController;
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

Route::get('/profile/edit', [ProfileController::class, 'edit'])
    ->middleware('auth')
    ->name('profile.edit');

Route::put('/profile', [ProfileController::class, 'update'])
    ->middleware('auth')
    ->name('profile.update');

Route::get('/miners', [MinerController::class, 'index'])
    ->middleware('auth')
    ->name('miners.index');

Route::get('/miners/create', [MinerController::class, 'create'])
    ->middleware('auth')
    ->name('miners.create');

Route::post('/miners', [MinerController::class, 'store'])
    ->middleware('auth')
    ->name('miners.store');

Route::get('/miners/{miner}/pool/edit', [MinerController::class, 'editPool'])
    ->middleware('auth')
    ->name('miners.pool.edit');

Route::patch('/miners/{miner}/pool', [MinerController::class, 'updatePool'])
    ->middleware(['auth', 'throttle:pool-updates'])
    ->name('miners.pool.update');

Route::get('/profile/avatar', [AvatarController::class, 'show'])
    ->middleware('auth')
    ->name('profile.avatar');
