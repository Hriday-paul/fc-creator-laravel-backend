<?php

use App\Http\Controllers\Auth;
use App\Http\Controllers\User;
use Illuminate\Support\Facades\Route;


Route::prefix('auth')->group(function () {
    Route::post('/signup', [Auth::class, 'create'])->name('auth.signup');
    Route::post('/login', [Auth::class, 'login']);
    Route::get('/', [Auth::class, 'index'])->name('auth.index');
});

Route::prefix('user')->group(function () {
    Route::get('/profile', [User::class, 'MyProfile'])->middleware('auth:sanctum');
});
