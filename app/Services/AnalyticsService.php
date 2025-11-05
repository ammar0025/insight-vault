<?php

namespace App\Services;

use App\Models\BudgetProfile;
use App\Models\Transaction;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsService
{
    public function getSpendingByCategory(BudgetProfile $budgetProfile, $startDate = null, $endDate = null): array
    {
        $cacheKey = "analytics.spending_by_category.{$budgetProfile->id}." . 
                    ($startDate ?? 'all') . '.' . ($endDate ?? 'all');

        return Cache::remember($cacheKey, 3600, function () use ($budgetProfile, $startDate, $endDate) {
            $query = Transaction::forBudgetProfile($budgetProfile->id)
                ->expense()
                ->with('category');

            if ($startDate && $endDate) {
                $query->inDateRange($startDate, $endDate);
            }

            return $query->select('category_id', DB::raw('SUM(amount) as total'))
                ->groupBy('category_id')
                ->get()
                ->map(function ($item) {
                    return [
                        'category' => $item->category ? $item->category->name : 'Uncategorized',
                        'amount' => (float) $item->total,
                    ];
                })
                ->toArray();
        });
    }

    public function getMonthlyTrends(BudgetProfile $budgetProfile, int $months = 12): array
    {
        $cacheKey = "analytics.monthly_trends.{$budgetProfile->id}.{$months}";

        return Cache::remember($cacheKey, 3600, function () use ($budgetProfile, $months) {
            $startDate = now()->subMonths($months)->startOfMonth();

            $transactions = Transaction::forBudgetProfile($budgetProfile->id)
                ->where('transaction_date', '>=', $startDate)
                ->select(
                    DB::raw('DATE_FORMAT(transaction_date, "%Y-%m") as month'),
                    'type',
                    DB::raw('SUM(amount) as total')
                )
                ->groupBy('month', 'type')
                ->orderBy('month')
                ->get();

            $result = [];
            foreach ($transactions as $transaction) {
                $month = $transaction->month;
                if (!isset($result[$month])) {
                    $result[$month] = [
                        'month' => $month,
                        'income' => 0,
                        'expense' => 0,
                        'net' => 0,
                    ];
                }
                $result[$month][$transaction->type] = (float) $transaction->total;
                $result[$month]['net'] = $result[$month]['income'] - $result[$month]['expense'];
            }

            return array_values($result);
        });
    }

    public function getCategoryComparison(BudgetProfile $budgetProfile, $period1Start, $period1End, $period2Start, $period2End): array
    {
        $period1 = $this->getSpendingByCategory($budgetProfile, $period1Start, $period1End);
        $period2 = $this->getSpendingByCategory($budgetProfile, $period2Start, $period2End);

        $comparison = [];
        $allCategories = array_unique(array_merge(
            array_column($period1, 'category'),
            array_column($period2, 'category')
        ));

        foreach ($allCategories as $category) {
            $amount1 = collect($period1)->where('category', $category)->first()['amount'] ?? 0;
            $amount2 = collect($period2)->where('category', $category)->first()['amount'] ?? 0;
            $change = $amount1 > 0 ? (($amount2 - $amount1) / $amount1) * 100 : 0;

            $comparison[] = [
                'category' => $category,
                'period1' => $amount1,
                'period2' => $amount2,
                'change_percent' => round($change, 2),
            ];
        }

        return $comparison;
    }

    public function clearCache(BudgetProfile $budgetProfile): void
    {
        $patterns = [
            "analytics.spending_by_category.{$budgetProfile->id}.*",
            "analytics.monthly_trends.{$budgetProfile->id}.*",
        ];

        foreach ($patterns as $pattern) {
            Cache::flush(); // In production, use more granular cache invalidation
        }
    }
}
