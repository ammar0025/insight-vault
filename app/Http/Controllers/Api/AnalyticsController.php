<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BudgetProfile;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __construct(
        protected AnalyticsService $analyticsService
    ) {}

    public function spendingByCategory(Request $request, BudgetProfile $budgetProfile)
    {
        $this->authorize('view', $budgetProfile);

        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $data = $this->analyticsService->getSpendingByCategory($budgetProfile, $startDate, $endDate);

        return response()->json($data);
    }

    public function monthlyTrends(Request $request, BudgetProfile $budgetProfile)
    {
        $this->authorize('view', $budgetProfile);

        $months = $request->get('months', 12);
        $data = $this->analyticsService->getMonthlyTrends($budgetProfile, $months);

        return response()->json($data);
    }

    public function categoryComparison(Request $request, BudgetProfile $budgetProfile)
    {
        $this->authorize('view', $budgetProfile);

        $request->validate([
            'period1_start' => 'required|date',
            'period1_end' => 'required|date',
            'period2_start' => 'required|date',
            'period2_end' => 'required|date',
        ]);

        $data = $this->analyticsService->getCategoryComparison(
            $budgetProfile,
            $request->get('period1_start'),
            $request->get('period1_end'),
            $request->get('period2_start'),
            $request->get('period2_end')
        );

        return response()->json($data);
    }
}
