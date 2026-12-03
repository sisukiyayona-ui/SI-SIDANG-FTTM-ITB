<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    // Throttle: maksimal 5 percobaan per menit per IP untuk mencegah brute force.
    Route::post('login', [LoginController::class, 'login'])->middleware('throttle:5,1');

    Route::get('login/sso', [LoginController::class, 'redirectToSSO'])->name('sso.redirect');
    Route::get('login/sso/callback', [LoginController::class, 'handleSSOCallback'])->name('sso.callback');

    Route::get('register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register'])->middleware('throttle:3,1');

    Route::get('forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email')->middleware('throttle:3,1');

    Route::get('reset-password/{token?}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update')->middleware('throttle:3,1');
});

Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth.dummy');
Route::get('logout', fn () => redirect()->route('login'));
