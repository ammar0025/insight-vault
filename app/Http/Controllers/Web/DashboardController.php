<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BudgetProfile;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(
        protected AnalyticsService $analyticsService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $budgetProfileId = $request->get('budget_profile', $user->budgetProfiles()->active()->first()?->id);

        if (!$budgetProfileId) {
            return view('dashboard.index', [
                'budgetProfiles' => $user->budgetProfiles,
                'budgetProfile' => null,
                'analytics' => null,
            ]);
        }

        $budgetProfile = BudgetProfile::findOrFail($budgetProfileId);
        $this->authorize('view', $budgetProfile);

        $spendingByCategory = $this->analyticsService->getSpendingByCategory($budgetProfile);
        $monthlyTrends = $this->analyticsService->getMonthlyTrends($budgetProfile, 6);

        return view('dashboard.index', [
            'budgetProfiles' => $user->budgetProfiles,
            'budgetProfile' => $budgetProfile,
            'analytics' => [
                'spending_by_category' => $spendingByCategory,
                'monthly_trends' => $monthlyTrends,
            ],
        ]);
    }
}
