<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleController;

// ------------------------------
// Home Page (fix for 404)
// ------------------------------
Route::get('/', function () {
    // If you have public/index.html
    if (file_exists(public_path('login.html'))) {
        return response()->file(public_path('login.html'));
    }

    // Or if you use Blade:
    // return view('index');

    return "Home page not found (no index.html or index.blade.php)";
})->name('home');

// ------------------------------
// Auth Pages
// ------------------------------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Dashboard Route
// ------------------------------
Route::middleware('auth')->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// ------------------------------
// Serve plain HTML files from /public
// ------------------------------
Route::get('/dictionary', function () {
    return response()->file(public_path('dictionary.html'));
})->name('dictionary');

Route::get('/signup', function () {
    return response()->file(public_path('signup.html'));
});

Route::get('/login-page', function () {
    return response()->file(public_path('login.html'));
});

// Add more if needed
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');
