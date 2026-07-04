<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\DailyUpdateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HandoverController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Daily Support Activity Tracker
|--------------------------------------------------------------------------
*/

// Redirect root to dashboard
Route::get('/', fn () => redirect()->route('dashboard'));

// ─── Authenticated Routes ────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Activities (admin: full CRUD | support: read-only index)
    Route::resource('activities', ActivityController::class)
        ->except(['show']);

    // Daily Updates
    Route::prefix('daily-updates')->name('daily-updates.')->group(function () {
        Route::get('/', [DailyUpdateController::class, 'index'])->name('index');
        Route::post('/', [DailyUpdateController::class, 'store'])->name('store');
        Route::put('/{dailyUpdate}', [DailyUpdateController::class, 'update'])->name('update');
    });

    // Handover Dashboard
    Route::get('/handover', [HandoverController::class, 'index'])->name('handover.index');

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/export/pdf', [ReportController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/export/excel', [ReportController::class, 'exportExcel'])->name('export.excel');
    });

    // Global Search
    Route::get('/search', [SearchController::class, 'index'])->name('search');

    // ─── Admin-only Routes ───────────────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });
});

// Breeze auth routes
require __DIR__ . '/auth.php';
