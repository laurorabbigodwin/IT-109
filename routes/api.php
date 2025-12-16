<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleController;

// --------------------------------------------------
// Public API Routes (No authentication needed)
// --------------------------------------------------

// API Register (for your JS)
Route::post('/auth/register', [AuthController::class, 'apiRegister']);

// API Login (for your JS)
Route::post('/auth/login', [AuthController::class, 'apiLogin']);

// Google OAuth
// Route::get('/google/redirect', [GoogleController::class, 'redirectToGoogle'])
//     ->name('google.redirect');

// Route::get('/google/callback', [GoogleController::class, 'handleGoogleCallback'])
//     ->name('google.callback');

Route::post('/auth/google', [GoogleController::class, 'authenticate']);


// --------------------------------------------------
// Protected API Routes (Require Sanctum Token)
// --------------------------------------------------
Route::middleware('auth:sanctum')->group(function () {

    // Example of a protected user endpoint
    Route::get('/user', function (\Illuminate\Http\Request $request) {
        return $request->user();
    });

    // API Logout
    Route::post('/logout', [AuthController::class, 'logout']);
});
