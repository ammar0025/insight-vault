<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\BudgetProfile;
use App\Events\TransactionCreated;
use App\Events\TransactionUpdated;
use App\Jobs\AutoCategorizeTransaction;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function __construct(
        protected AnalyticsService $analyticsService
    ) {}

    public function index(Request $request)
    {
        $budgetProfileId = $request->get('budget_profile_id');
        
        $query = Transaction::query();

        if ($budgetProfileId) {
            $budgetProfile = BudgetProfile::findOrFail($budgetProfileId);
            $this->authorize('view', $budgetProfile);
            $query->forBudgetProfile($budgetProfileId);
        } else {
            // Get transactions from user's budget profiles
            $budgetProfileIds = BudgetProfile::where('user_id', $request->user()->id)
                ->pluck('id');
            $query->whereIn('budget_profile_id', $budgetProfileIds);
        }

        if ($request->has('type')) {
            $query->where('type', $request->get('type'));
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->inDateRange($request->get('start_date'), $request->get('end_date'));
        }

        return response()->json($query->with(['category', 'budgetProfile'])->paginate(20));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'budget_profile_id' => 'required|exists:budget_profiles,id',
            'category_id' => 'nullable|exists:categories,id',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'required|string|max:255',
            'transaction_date' => 'required|date',
            'payment_method' => 'nullable|string|max:255',
        ]);

        $budgetProfile = BudgetProfile::findOrFail($validated['budget_profile_id']);
        $this->authorize('view', $budgetProfile);

        $transaction = Transaction::create($validated);

        if (!$transaction->category_id) {
            AutoCategorizeTransaction::dispatch($transaction);
        }

        event(new TransactionCreated($transaction));
        $this->analyticsService->clearCache($budgetProfile);

        return response()->json($transaction->load(['category', 'budgetProfile']), 201);
    }

    public function show(Transaction $transaction)
    {
        $this->authorize('view', $transaction);
        return response()->json($transaction->load(['category', 'budgetProfile']));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $this->authorize('update', $transaction);

        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'required|string|max:255',
            'transaction_date' => 'required|date',
            'payment_method' => 'nullable|string|max:255',
        ]);

        $transaction->update($validated);
        event(new TransactionUpdated($transaction));
        $this->analyticsService->clearCache($transaction->budgetProfile);

        return response()->json($transaction->load(['category', 'budgetProfile']));
    }

    public function destroy(Transaction $transaction)
    {
        $this->authorize('delete', $transaction);
        $budgetProfile = $transaction->budgetProfile;
        $transaction->delete();
        $this->analyticsService->clearCache($budgetProfile);

        return response()->json(['message' => 'Transaction deleted successfully']);
    }
}
