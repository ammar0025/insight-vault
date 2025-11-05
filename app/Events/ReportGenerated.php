<?php

namespace App\Events;

use App\Models\User;
use App\Models\BudgetProfile;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReportGenerated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public User $user,
        public BudgetProfile $budgetProfile,
        public string $reportType,
        public string $filePath
    ) {}
}
