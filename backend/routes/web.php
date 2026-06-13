<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\SignalAdminController;
use App\Http\Controllers\Admin\AnalysisAdminController;
use App\Http\Controllers\Admin\SubscriptionAdminController;
use App\Http\Controllers\Admin\NotificationAdminController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

// ─── Admin Auth ─────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('login',  [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login.post');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Dashboard
        Route::get('/',          [DashboardController::class, 'index'])->name('dashboard');
        Route::get('dashboard',  [DashboardController::class, 'index'])->name('dashboard.index');
        Route::get('dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

        // Users
        Route::resource('users', UserController::class);
        Route::put('users/{user}/ban',    [UserController::class, 'ban'])->name('users.ban');
        Route::put('users/{user}/unban',  [UserController::class, 'unban'])->name('users.unban');

        // Plans
        Route::resource('plans', PlanController::class);
        Route::put('plans/{plan}/toggle', [PlanController::class, 'toggle'])->name('plans.toggle');

        // Signals
        Route::resource('signals', SignalAdminController::class);
        Route::put('signals/{signal}/close', [SignalAdminController::class, 'close'])->name('signals.close');

        // Chart Analyses
        Route::get('analyses',       [AnalysisAdminController::class, 'index'])->name('analyses.index');
        Route::get('analyses/{id}',  [AnalysisAdminController::class, 'show'])->name('analyses.show');
        Route::delete('analyses/{id}', [AnalysisAdminController::class, 'destroy'])->name('analyses.destroy');

        // Subscriptions
        Route::get('subscriptions',            [SubscriptionAdminController::class, 'index'])->name('subscriptions.index');
        Route::get('subscriptions/{id}',       [SubscriptionAdminController::class, 'show'])->name('subscriptions.show');

        // Push Notifications
        Route::get('notifications',         [NotificationAdminController::class, 'index'])->name('notifications.index');
        Route::get('notifications/create',  [NotificationAdminController::class, 'create'])->name('notifications.create');
        Route::post('notifications',        [NotificationAdminController::class, 'send'])->name('notifications.send');

        // Settings
        Route::get('settings',   [SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings',   [SettingsController::class, 'update'])->name('settings.update');
    });
});

// Redirect root to admin
Route::get('/', fn() => redirect('/admin'));
