<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BudgetProfileController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\AnalyticsController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Budget Profiles
    Route::apiResource('budget-profiles', BudgetProfileController::class);
    
    // Transactions
    Route::apiResource('transactions', TransactionController::class);
    
    // Analytics
    Route::prefix('budget-profiles/{budgetProfile}/analytics')->group(function () {
        Route::get('spending-by-category', [AnalyticsController::class, 'spendingByCategory'])->name('analytics.spending-by-category');
        Route::get('monthly-trends', [AnalyticsController::class, 'monthlyTrends'])->name('analytics.monthly-trends');
        Route::get('category-comparison', [AnalyticsController::class, 'categoryComparison'])->name('analytics.category-comparison');
    });
});
