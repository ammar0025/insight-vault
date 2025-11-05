<?php

namespace App\Providers;

use App\Events\TransactionCreated;
use App\Events\TransactionUpdated;
use App\Events\LargeExpenseAdded;
use App\Events\ReportGenerated;
use App\Listeners\LogTransactionActivity;
use App\Listeners\LogLargeExpense;
use App\Listeners\LogReportGeneration;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        TransactionCreated::class => [
            LogTransactionActivity::class . '@handleTransactionCreated',
        ],
        TransactionUpdated::class => [
            LogTransactionActivity::class . '@handleTransactionUpdated',
        ],
        LargeExpenseAdded::class => [
            LogLargeExpense::class,
        ],
        ReportGenerated::class => [
            LogReportGeneration::class,
        ],
    ];

    public function boot(): void
    {
        //
    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
