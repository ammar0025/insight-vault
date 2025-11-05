<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BudgetProfile;
use App\Services\ReportService;
use App\Notifications\MonthlyReportNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    public function generateMonthly(Request $request, BudgetProfile $budgetProfile)
    {
        $this->authorize('view', $budgetProfile);

        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $filePath = $this->reportService->generateMonthlyReport($budgetProfile, $year, $month);

        // Send notification
        $budgetProfile->user->notify(new MonthlyReportNotification($budgetProfile, $filePath));

        return Storage::download($filePath);
    }
}
