<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ChartAnalysisController;
use App\Http\Controllers\API\SignalController;
use App\Http\Controllers\API\SubscriptionController;
use App\Http\Controllers\API\TradingJournalController;
use App\Http\Controllers\API\WatchlistController;
use App\Http\Controllers\API\NotificationController;
use App\Http\Controllers\API\MarketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ─── Public Routes ─────────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('register',        [AuthController::class, 'register']);
    Route::post('login',           [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
});

// Plans (public)
Route::get('plans', [SubscriptionController::class, 'plans']);

// App info (public)
Route::get('app/settings', [\App\Http\Controllers\API\AppController::class, 'settings']);

// ─── Authenticated Routes ───────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('logout',          [AuthController::class, 'logout']);
        Route::get('me',               [AuthController::class, 'me']);
        Route::put('profile',          [AuthController::class, 'updateProfile']);
        Route::put('change-password',  [AuthController::class, 'changePassword']);
        Route::put('fcm-token',        [AuthController::class, 'updateFcmToken']);
        Route::delete('account',       [AuthController::class, 'deleteAccount']);
    });

    // Subscription
    Route::prefix('subscriptions')->group(function () {
        Route::get('/',               [SubscriptionController::class, 'index']);
        Route::post('/',              [SubscriptionController::class, 'subscribe']);
        Route::get('current',         [SubscriptionController::class, 'current']);
        Route::post('{id}/cancel',    [SubscriptionController::class, 'cancel']);
        Route::post('verify-receipt', [SubscriptionController::class, 'verifyReceipt']);
    });

    // Chart Analysis
    Route::prefix('analyses')->group(function () {
        Route::get('/',          [ChartAnalysisController::class, 'index']);
        Route::post('/',         [ChartAnalysisController::class, 'store']);
        Route::get('{id}',       [ChartAnalysisController::class, 'show']);
        Route::delete('{id}',    [ChartAnalysisController::class, 'destroy']);
    });

    // Trading Signals
    Route::prefix('signals')->group(function () {
        Route::get('/',        [SignalController::class, 'index']);
        Route::get('{id}',     [SignalController::class, 'show']);
    });

    // Trading Journal
    Route::prefix('journal')->group(function () {
        Route::get('/',        [TradingJournalController::class, 'index']);
        Route::post('/',       [TradingJournalController::class, 'store']);
        Route::get('stats',    [TradingJournalController::class, 'stats']);
        Route::get('{id}',     [TradingJournalController::class, 'show']);
        Route::put('{id}',     [TradingJournalController::class, 'update']);
        Route::delete('{id}',  [TradingJournalController::class, 'destroy']);
    });

    // Watchlist
    Route::prefix('watchlist')->group(function () {
        Route::get('/',        [WatchlistController::class, 'index']);
        Route::post('/',       [WatchlistController::class, 'store']);
        Route::delete('{id}',  [WatchlistController::class, 'destroy']);
    });

    // Notifications
    Route::prefix('notifications')->group(function () {
        Route::get('/',               [NotificationController::class, 'index']);
        Route::put('{id}/read',       [NotificationController::class, 'markRead']);
        Route::put('read-all',        [NotificationController::class, 'markAllRead']);
        Route::get('unread-count',    [NotificationController::class, 'unreadCount']);
    });

    // Market Data
    Route::prefix('market')->group(function () {
        Route::get('prices',   [MarketController::class, 'prices']);
        Route::get('{symbol}', [MarketController::class, 'symbol']);
    });
});
