<?php

namespace App\Listeners;

use App\Events\TransactionCreated;
use App\Events\TransactionUpdated;
use Illuminate\Support\Facades\Log;

class LogTransactionActivity
{
    public function handleTransactionCreated(TransactionCreated $event): void
    {
        activity()
            ->causedBy($event->transaction->budgetProfile->user)
            ->performedOn($event->transaction)
            ->withProperties([
                'amount' => $event->transaction->amount,
                'type' => $event->transaction->type,
                'description' => $event->transaction->description,
            ])
            ->log('Transaction created');
    }

    public function handleTransactionUpdated(TransactionUpdated $event): void
    {
        activity()
            ->causedBy($event->transaction->budgetProfile->user)
            ->performedOn($event->transaction)
            ->withProperties([
                'amount' => $event->transaction->amount,
                'type' => $event->transaction->type,
            ])
            ->log('Transaction updated');
    }

}
