<?php

namespace App\Services;

use App\Models\BudgetProfile;
use App\Models\Transaction;
use App\Events\ReportGenerated;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ReportService
{
    public function __construct(
        protected AnalyticsService $analyticsService
    ) {}

    public function generateMonthlyReport(BudgetProfile $budgetProfile, $year = null, $month = null): string
    {
        $year = $year ?? now()->year;
        $month = $month ?? now()->month;

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        $transactions = Transaction::forBudgetProfile($budgetProfile->id)
            ->inDateRange($startDate, $endDate)
            ->with('category')
            ->orderBy('transaction_date')
            ->get();

        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $net = $totalIncome - $totalExpense;

        $spendingByCategory = $this->analyticsService->getSpendingByCategory($budgetProfile, $startDate, $endDate);

        $data = [
            'budgetProfile' => $budgetProfile,
            'year' => $year,
            'month' => $month,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'transactions' => $transactions,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'net' => $net,
            'spendingByCategory' => $spendingByCategory,
        ];

        $pdf = Pdf::loadView('reports.monthly', $data);
        
        $fileName = "monthly_report_{$budgetProfile->id}_{$year}_{$month}.pdf";
        $filePath = "reports/{$fileName}";
        
        Storage::put($filePath, $pdf->output());

        event(new ReportGenerated(
            $budgetProfile->user,
            $budgetProfile,
            'monthly',
            $filePath
        ));

        return $filePath;
    }

    public function getReportPath(string $filePath): string
    {
        return Storage::path($filePath);
    }
}
