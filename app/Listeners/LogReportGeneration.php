<?php

namespace App\Listeners;

use App\Events\ReportGenerated;
use Illuminate\Support\Facades\Log;

class LogReportGeneration
{
    public function handle(ReportGenerated $event): void
    {
        activity()
            ->causedBy($event->user)
            ->performedOn($event->budgetProfile)
            ->withProperties([
                'report_type' => $event->reportType,
                'file_path' => $event->filePath,
            ])
            ->log('Report generated');
        
        Log::info('Report generated', [
            'user_id' => $event->user->id,
            'budget_profile_id' => $event->budgetProfile->id,
            'report_type' => $event->reportType,
        ]);
    }
}
