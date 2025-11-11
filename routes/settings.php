<?php

use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\TwoFactorAuthenticationController;
use App\Http\Controllers\Settings\NotificationsController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Redirect /settings to profile
    Route::redirect('settings', '/settings/profile');

    // Profile Routes
    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Password Routes
    Route::get('settings/password', [PasswordController::class, 'edit'])->name('user-password.edit');
    Route::put('settings/password', [PasswordController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('user-password.update');

    // Two-Factor Authentication Routes
    Route::get('settings/two-factor', [TwoFactorAuthenticationController::class, 'show'])
        ->name('two-factor.show');
    Route::post('settings/two-factor', [TwoFactorAuthenticationController::class, 'store'])
        ->name('two-factor.store');
    Route::delete('settings/two-factor', [TwoFactorAuthenticationController::class, 'destroy'])
        ->name('two-factor.destroy');

    // Notifications Routes
    Route::get('settings/notifications', [NotificationsController::class, 'edit'])
        ->name('notifications.edit');
    Route::put('settings/notifications', [NotificationsController::class, 'update'])
        ->name('notifications.update');
});
