<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard Manager Routes
Route::prefix('dashboard')->group(function () {
    Route::get('/manager', [DashboardController::class, 'manager'])->name('dashboard.manager');
    
    // API Routes pour le dashboard
    Route::prefix('api')->group(function () {
        Route::get('/kpis', [DashboardController::class, 'getKPIsJson'])->name('api.dashboard.kpis');
        Route::get('/activities', [DashboardController::class, 'getActivitiesJson'])->name('api.dashboard.activities');
        Route::get('/alerts', [DashboardController::class, 'getAlertsJson'])->name('api.dashboard.alerts');
        Route::get('/chart-data', [DashboardController::class, 'getChartDataJson'])->name('api.dashboard.chart');
    });
});
