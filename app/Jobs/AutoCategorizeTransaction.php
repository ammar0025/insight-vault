<?php

namespace App\Jobs;

use App\Models\Transaction;
use App\Models\Category;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AutoCategorizeTransaction implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Transaction $transaction
    ) {}

    public function handle(): void
    {
        if ($this->transaction->category_id) {
            return; // Already categorized
        }

        $budgetProfile = $this->transaction->budgetProfile;
        $description = strtolower($this->transaction->description);

        // Get all categories for this budget profile that match the transaction type
        $categories = Category::where('budget_profile_id', $budgetProfile->id)
            ->where('type', $this->transaction->type)
            ->get();

        foreach ($categories as $category) {
            if ($category->matchesRule($this->transaction->description)) {
                $this->transaction->update(['category_id' => $category->id]);
                return;
            }
        }

        // If no match found, you could set a default "Uncategorized" category
        // or leave it null for manual categorization
    }
}
