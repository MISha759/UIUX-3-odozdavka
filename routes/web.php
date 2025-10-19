<?php

use Illuminate\Support\Facades\Route;
use App\Http\Admin\UserController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showKeyForm'])->name('register.key');
    Route::post('/register/verify-key', [AuthController::class, 'verifyKey'])->name('register.verify-key');
    Route::get('/register/form', [AuthController::class, 'showRegisterForm'])->name('register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes - protected by admin middleware
Route::middleware(['auth', 'admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::prefix('user')->name('user.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('dashboard');
            // Registration keys management
            Route::post('/generate-key', [UserController::class, 'generateKey'])->name('generate-key');
            Route::delete('/keys/{key}', [UserController::class, 'deleteKey'])->name('delete-key');
        });
    });
});
