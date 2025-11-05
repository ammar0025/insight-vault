<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\BudgetProfile;
use App\Models\Category;
use App\Events\TransactionCreated;
use App\Events\TransactionUpdated;
use App\Events\LargeExpenseAdded;
use App\Jobs\AutoCategorizeTransaction;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function __construct(
        protected AnalyticsService $analyticsService
    ) {}

    public function index(Request $request)
    {
        $budgetProfileId = $request->get('budget_profile');
        
        if (!$budgetProfileId) {
            $budgetProfile = Auth::user()->budgetProfiles()->active()->first();
            if (!$budgetProfile) {
                return redirect()->route('budget-profiles.create')
                    ->with('info', 'Please create a budget profile first.');
            }
            $budgetProfileId = $budgetProfile->id;
        }

        $budgetProfile = BudgetProfile::findOrFail($budgetProfileId);
        $this->authorize('view', $budgetProfile);

        $transactions = Transaction::forBudgetProfile($budgetProfileId)
            ->with('category')
            ->latest('transaction_date')
            ->paginate(20);

        return view('transactions.index', [
            'budgetProfile' => $budgetProfile,
            'transactions' => $transactions,
        ]);
    }

    public function create(Request $request)
    {
        $budgetProfileId = $request->get('budget_profile');
        $budgetProfile = $budgetProfileId 
            ? BudgetProfile::findOrFail($budgetProfileId)
            : Auth::user()->budgetProfiles()->active()->first();

        if (!$budgetProfile) {
            return redirect()->route('budget-profiles.create')
                ->with('info', 'Please create a budget profile first.');
        }

        $this->authorize('view', $budgetProfile);

        $categories = Category::where('budget_profile_id', $budgetProfile->id)->get();

        return view('transactions.create', [
            'budgetProfile' => $budgetProfile,
            'categories' => $categories,
        ]);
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

        // Auto-categorize if no category provided
        if (!$transaction->category_id) {
            AutoCategorizeTransaction::dispatch($transaction);
        }

        event(new TransactionCreated($transaction));

        // Check for large expense
        $largeExpenseThreshold = config('insightvault.large_expense_threshold', 1000);
        if ($transaction->type === 'expense' && $transaction->amount >= $largeExpenseThreshold) {
            event(new LargeExpenseAdded($transaction));
        }

        // Clear analytics cache
        $this->analyticsService->clearCache($budgetProfile);

        return redirect()->route('transactions.index', ['budget_profile' => $budgetProfile->id])
            ->with('success', 'Transaction created successfully.');
    }

    public function show(Transaction $transaction)
    {
        $this->authorize('view', $transaction);
        $transaction->load(['category', 'budgetProfile']);
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $this->authorize('update', $transaction);
        $categories = Category::where('budget_profile_id', $transaction->budget_profile_id)->get();
        return view('transactions.edit', compact('transaction', 'categories'));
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

        // Clear analytics cache
        $this->analyticsService->clearCache($transaction->budgetProfile);

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        $this->authorize('delete', $transaction);
        $budgetProfile = $transaction->budgetProfile;
        $transaction->delete();

        // Clear analytics cache
        $this->analyticsService->clearCache($budgetProfile);

        return redirect()->route('transactions.index', ['budget_profile' => $budgetProfile->id])
            ->with('success', 'Transaction deleted successfully.');
    }
}
