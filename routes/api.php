<?php

use App\Http\Controllers\Auth;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\User;
use Illuminate\Support\Facades\Route;


Route::prefix('auth')->group(function () {
    Route::post('/signup', [Auth::class, 'create'])->name('auth.signup');
    Route::post('/resend-otp', [Auth::class, 'resendOtp'])->name('auth.resend-otp');
    Route::post('/verify-otp', [OtpController::class, 'verifyEmailOtp'])->name('auth.verify-otp');
    Route::post('/forgot-password', [Auth::class, 'forgotPassword'])->name('auth.forgot-password');
    Route::post('/verify-reset-otp', [OtpController::class, 'verifyPasswordResetOtp'])->name('auth.verify-reset-otp');
    Route::post('/reset-password', [Auth::class, 'resetPassword'])->name('auth.reset-password');
    Route::post('/login', [Auth::class, 'login'])->name('auth.login');
});

Route::prefix('user')->group(function () {
    Route::get('/profile', [User::class, 'MyProfile'])->middleware('auth:sanctum');
});
