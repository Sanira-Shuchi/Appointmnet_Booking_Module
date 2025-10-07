<?php

use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Admin\Auth\RegisteredUserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

/// 🔓 Admin Register (always visible, no middleware)
Route::get('/admin/register', [RegisteredUserController::class, 'create'])
    ->name('admin.register');

Route::post('/admin/register', [RegisteredUserController::class, 'store']);

/// 🟢 Guest Admin Routes (যখন এখনো login করে নাই)
Route::prefix('admin')->middleware('guest:admin')->group(function () {
    // Admin Login
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('admin.login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

/// 🟢 Authenticated Admin Routes (যখন login হয়ে গেছে)
Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Admin Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('admin.logout');
});
