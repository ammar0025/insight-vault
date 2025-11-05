<?php

namespace App\Console\Commands;

use App\Jobs\ProcessRecurringTransactions;
use Illuminate\Console\Command;

class ProcessRecurringTransactionsCommand extends Command
{
    protected $signature = 'insightvault:process-recurring-transactions';
    protected $description = 'Process recurring transactions and create new transactions';

    public function handle(): int
    {
        $this->info('Processing recurring transactions...');
        
        ProcessRecurringTransactions::dispatch();
        
        $this->info('Recurring transactions processing job dispatched.');
        
        return Command::SUCCESS;
    }
}
