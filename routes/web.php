<?php

use Illuminate\Support\Facades\Route;
use App\Http\Admin\UserController;
use App\Http\Admin\LessonsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LessonsPublicController;

// Verejné stránky pre študentov
Route::get('/', [LessonsPublicController::class, 'index'])->name('lessons.index');
Route::get('/lekcie/{id}', [LessonsPublicController::class, 'show'])->name('lessons.show');

// Language switcher
Route::post('/set-language/{lang}', function ($lang) {
    if (in_array($lang, ['sk', 'en'])) {
        session(['lang' => $lang]);
    }
    return response()->json(['success' => true]);
})->name('set.language');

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
        // Redirect /admin to /admin/lessons
        Route::get('/', function () {
            return redirect()->route('admin.lessons.index');
        });
        
        Route::prefix('user')->name('user.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('dashboard');
            // Registration keys management
            Route::post('/generate-key', [UserController::class, 'generateKey'])->name('generate-key');
            Route::delete('/keys/{key}', [UserController::class, 'deleteKey'])->name('delete-key');
        });
        
        // Lessons management
        Route::prefix('lessons')->name('lessons.')->group(function () {
            Route::get('/', [LessonsController::class, 'index'])->name('index');
            Route::get('/create', [LessonsController::class, 'create'])->name('create');
            Route::post('/', [LessonsController::class, 'store'])->name('store');
            Route::post('/upload-image', [LessonsController::class, 'uploadImage'])->name('upload-image');
            Route::get('/{id}', [LessonsController::class, 'detail'])->name('detail');
            Route::get('/{id}/edit', [LessonsController::class, 'edit'])->name('edit');
            Route::put('/{id}', [LessonsController::class, 'update'])->name('update');
            Route::delete('/{id}', [LessonsController::class, 'destroy'])->name('destroy');
        });
    });
});
