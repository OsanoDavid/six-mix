<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Auth\SixMixAuthController;
use App\Http\Controllers\MemberDashboardController;
use App\Http\Controllers\ProfileSetupController;
use Illuminate\Support\Facades\Route;

// Public Home Page (Shows Gallery Samples)
Route::get('/', [ActivityController::class, 'index'])->name('home');
Route::get('/activities/{activity}/images/{imageIndex}', [ActivityController::class, 'showImage'])
    ->whereNumber('imageIndex')
    ->name('activities.images.show');

// Login & Logout Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [SixMixAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [SixMixAuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [SixMixAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated Member Routes (Redirects to /login if guest, then returns here)
Route::middleware('auth')->group(function () {
    Route::get('/profile/setup', [ProfileSetupController::class, 'show'])->name('profile.setup');
    Route::put('/profile/setup', [ProfileSetupController::class, 'update'])->name('profile.setup.update');
    Route::post('/profile/setup/exit', [ProfileSetupController::class, 'exit'])->name('profile.setup.exit');

    Route::middleware('profile.setup.required')->group(function () {
        Route::get('/dashboard', [MemberDashboardController::class, 'index'])->name('member.dashboard');
        Route::get('/gallery', [ActivityController::class, 'gallery'])->name('gallery');
        Route::get('/hub/{section}', [ActivityController::class, 'hub'])->name('hub.show');
        Route::get('/activities/{activity}/download', [ActivityController::class, 'download'])->name('activities.download');
        Route::get('/activities/{activity}/images/{imageIndex}/download', [ActivityController::class, 'downloadImage'])->name('activities.images.download');
        Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
        Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');
    });
});

// Administrator Only Routes
Route::middleware(['auth', 'profile.setup.required', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/users', [AdminDashboardController::class, 'storeUser'])->name('users.store');
    Route::patch('/users/{user}/role', [AdminDashboardController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('users.destroy');
});
