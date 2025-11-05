<?php

use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\BudgetProfileController;
use App\Http\Controllers\Web\TransactionController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Budget Profiles
    Route::resource('budget-profiles', BudgetProfileController::class);
    
    // Transactions
    Route::resource('transactions', TransactionController::class);
    
    // Categories
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::get('budget-profiles/{budgetProfile}/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('budget-profiles/{budgetProfile}/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('budget-profiles/{budgetProfile}/categories', [CategoryController::class, 'store'])->name('categories.store');
    
    // Reports
    Route::get('budget-profiles/{budgetProfile}/reports/monthly', [ReportController::class, 'generateMonthly'])->name('reports.monthly');
});

require __DIR__.'/auth.php';
