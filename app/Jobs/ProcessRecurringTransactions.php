<?php

namespace App\Jobs;

use App\Models\RecurringTransaction;
use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessRecurringTransactions implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $recurringTransactions = RecurringTransaction::active()
            ->where('start_date', '<=', now())
            ->get();

        foreach ($recurringTransactions as $recurring) {
            if ($recurring->shouldProcessToday()) {
                $this->createTransactionFromRecurring($recurring);
            }
        }
    }

    protected function createTransactionFromRecurring(RecurringTransaction $recurring): void
    {
        // Check if transaction already exists for today
        $existing = Transaction::where('recurring_transaction_id', $recurring->id)
            ->where('transaction_date', now()->toDateString())
            ->first();

        if ($existing) {
            return;
        }

        Transaction::create([
            'budget_profile_id' => $recurring->budget_profile_id,
            'category_id' => $recurring->category_id,
            'type' => $recurring->type,
            'amount' => $recurring->amount,
            'description' => $recurring->description,
            'transaction_date' => now()->toDateString(),
            'is_recurring' => true,
            'recurring_transaction_id' => $recurring->id,
            'metadata' => [
                'source' => 'recurring',
                'frequency' => $recurring->frequency,
            ],
        ]);

        $recurring->update(['last_processed_date' => now()->toDateString()]);

        Log::info('Recurring transaction processed', [
            'recurring_transaction_id' => $recurring->id,
            'description' => $recurring->description,
        ]);
    }
}
