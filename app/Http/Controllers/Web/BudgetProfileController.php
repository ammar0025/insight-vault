<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BudgetProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetProfileController extends Controller
{
    public function index()
    {
        $budgetProfiles = Auth::user()->budgetProfiles;
        return view('budget-profiles.index', compact('budgetProfiles'));
    }

    public function create()
    {
        return view('budget-profiles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:personal,family,business',
            'monthly_budget_limit' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $budgetProfile = Auth::user()->budgetProfiles()->create($validated);

        return redirect()->route('budget-profiles.show', $budgetProfile)
            ->with('success', 'Budget profile created successfully.');
    }

    public function show(BudgetProfile $budgetProfile)
    {
        $this->authorize('view', $budgetProfile);
        
        $budgetProfile->load(['categories', 'transactions' => function ($query) {
            $query->latest('transaction_date')->limit(10);
        }]);

        return view('budget-profiles.show', compact('budgetProfile'));
    }

    public function edit(BudgetProfile $budgetProfile)
    {
        $this->authorize('update', $budgetProfile);
        return view('budget-profiles.edit', compact('budgetProfile'));
    }

    public function update(Request $request, BudgetProfile $budgetProfile)
    {
        $this->authorize('update', $budgetProfile);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:personal,family,business',
            'monthly_budget_limit' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $budgetProfile->update($validated);

        return redirect()->route('budget-profiles.show', $budgetProfile)
            ->with('success', 'Budget profile updated successfully.');
    }

    public function destroy(BudgetProfile $budgetProfile)
    {
        $this->authorize('delete', $budgetProfile);
        $budgetProfile->delete();

        return redirect()->route('budget-profiles.index')
            ->with('success', 'Budget profile deleted successfully.');
    }
}
