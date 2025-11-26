<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DiaryEntryController;
use App\Http\Controllers\MetaTraderController;
use App\Http\Controllers\TradeController;
use App\Http\Controllers\TradeHistoryController;
use App\Http\Controllers\TradeImportController;
use App\Http\Controllers\ConfluenceController;
use Illuminate\Support\Facades\Route;

// Guest routes (authentication)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [AuthController::class, 'dashboard']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Trade routes
    Route::get('/trades', [TradeController::class, 'index'])->name('trades.index');
    Route::post('/trades', [TradeController::class, 'store'])->name('trades.store');
    Route::get('/trades/{id}', [TradeController::class, 'show'])->name('trades.show');
    Route::put('/trades/{id}', [TradeController::class, 'update'])->name('trades.update');
    Route::delete('/trades/{id}', [TradeController::class, 'destroy'])->name('trades.destroy');
    Route::post('/trades/{id}/screenshot', [TradeController::class, 'uploadScreenshot'])->name('trades.screenshot.upload');
    Route::post('/trades/import', [TradeImportController::class, 'import'])->name('trades.import');

    // MetaTrader routes
    Route::post('/metatrader/connect', [MetaTraderController::class, 'connect'])->name('metatrader.connect');
    Route::get('/metatrader/import-all-trades', [MetaTraderController::class, 'importAllTrades'])->name('metatrader.import-all');
    Route::get('/metatrader/auto-sync', [MetaTraderController::class, 'autoSyncTrades'])->name('metatrader.auto-sync');

    // UPDATED: Journal routes - now handles confluence data from URL
    Route::get('/journal', [TradeController::class, 'indexWithConfluence'])->name('journal.index');

    // Diary routes
    Route::get('/diary', [DiaryEntryController::class, 'index'])->name('diary.index');
    Route::post('/diary', [DiaryEntryController::class, 'store'])->name('diary.store');
    Route::get('/diary/{diaryEntry}', [DiaryEntryController::class, 'show'])->name('diary.show');
    Route::put('/diary/{diaryEntry}', [DiaryEntryController::class, 'update'])->name('diary.update');
    Route::delete('/diary/{diaryEntry}', [DiaryEntryController::class, 'destroy'])->name('diary.destroy');
    Route::get('/diary-stats', [DiaryEntryController::class, 'stats'])->name('diary.stats');

    // Enhanced Confluence Calculator routes
    Route::prefix('confluence')->name('confluence.')->group(function () {
        // Main confluence calculator page
        Route::get('/', [ConfluenceController::class, 'index'])->name('index');

        // Analysis endpoints
        Route::post('/analyze', [ConfluenceController::class, 'analyze'])->name('analyze');
        Route::post('/save-analysis', [ConfluenceController::class, 'saveAnalysis'])->name('save');

        // NEW: Export to journal endpoint
        Route::post('/export-to-journal', [ConfluenceController::class, 'exportToJournal'])->name('export-journal');

        // Execute trade from analysis
        Route::post('/{analysis}/execute-trade', [ConfluenceController::class, 'executeTradeFromAnalysis'])->name('execute-trade');

        // Analysis history and management
        Route::get('/history', [ConfluenceController::class, 'history'])->name('history');
        Route::delete('/{analysis}', [ConfluenceController::class, 'destroy'])->name('destroy');

        // Performance analytics
        Route::get('/performance', [ConfluenceController::class, 'getAnalysisPerformance'])->name('performance');

        // Analysis templates (for future implementation)
        Route::get('/templates', [ConfluenceController::class, 'getTemplates'])->name('templates');
        Route::post('/templates', [ConfluenceController::class, 'saveTemplate'])->name('save-template');
    });

    // Equity routes
    Route::get('/equity', [TradeController::class, 'getEquityData'])->name('equity.index');
    Route::get('/equity/filter', [TradeController::class, 'filterEquityData'])->name('equity.filter');
});
