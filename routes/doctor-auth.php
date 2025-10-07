<?php


use App\Http\Controllers\Doctor\Auth\RegisteredUserController;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

// 🟢 Guest Doctor Routes (যখন এখনো login করে নাই)
Route::prefix('doctor')->middleware('guest:doctor')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('doctor.register');

    Route::post('register', [RegisteredUserController::class, 'store']);
    // Doctor Login
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('doctor.login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// 🟢 Authenticated Doctor Routes (যখন login হয়ে গেছে)
Route::prefix('doctor')->middleware('auth:doctor')->group(function () {
    // Doctor Dashboard
    Route::get('/dashboard', function () {
        return view('doctor.dashboard');
    })->name('doctor.dashboard');

    // Doctor Logout
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('doctor.logout');
});


