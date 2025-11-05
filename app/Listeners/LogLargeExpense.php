<?php

namespace App\Listeners;

use App\Events\LargeExpenseAdded;
use Illuminate\Support\Facades\Log;

class LogLargeExpense
{
    public function handle(LargeExpenseAdded $event): void
    {
        $threshold = config('insightvault.large_expense_threshold', 1000);
        
        activity()
            ->causedBy($event->transaction->budgetProfile->user)
            ->performedOn($event->transaction)
            ->withProperties([
                'amount' => $event->transaction->amount,
                'threshold' => $threshold,
            ])
            ->log('Large expense detected');
        
        Log::warning('Large expense added', [
            'transaction_id' => $event->transaction->id,
            'amount' => $event->transaction->amount,
            'user_id' => $event->transaction->budgetProfile->user_id,
        ]);
    }
}
