<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Public routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->name('register.submit');

// Social login routes
Route::get('/auth/google', [LoginController::class, 'redirectToGoogle'])->name('auth.google');
Route::post('/auth/google/process', [LoginController::class, 'processGoogleLogin'])->name('auth.google.process');
Route::get('/auth/microsoft', [LoginController::class, 'redirectToMicrosoft'])->name('auth.microsoft');
Route::post('/auth/microsoft/process', [LoginController::class, 'processMicrosoftLogin'])->name('auth.microsoft.process');

// Hapus route social-login yang duplikat karena sudah ada di controller

// Protected routes
Route::get('/dashboard', [LoginController::class, 'dashboard'])->name('dashboard');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Tambahkan route ini
Route::post('/auth/{provider}/handle', [LoginController::class, 'handleSocialLogin'])->name('auth.social.handle');