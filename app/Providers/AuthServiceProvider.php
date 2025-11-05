<?php

namespace App\Providers;

use App\Models\BudgetProfile;
use App\Models\Transaction;
use App\Policies\BudgetProfilePolicy;
use App\Policies\TransactionPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        BudgetProfile::class => BudgetProfilePolicy::class,
        Transaction::class => TransactionPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
