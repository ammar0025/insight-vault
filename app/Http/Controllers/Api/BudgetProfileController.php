<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BudgetProfile;
use Illuminate\Http\Request;

class BudgetProfileController extends Controller
{
    public function index(Request $request)
    {
        $budgetProfiles = BudgetProfile::where('user_id', $request->user()->id)
            ->with(['categories', 'transactions' => function ($query) {
                $query->latest('transaction_date')->limit(5);
            }])
            ->get();

        return response()->json($budgetProfiles);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:personal,family,business',
            'monthly_budget_limit' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $budgetProfile = $request->user()->budgetProfiles()->create($validated);

        return response()->json($budgetProfile, 201);
    }

    public function show(BudgetProfile $budgetProfile)
    {
        $this->authorize('view', $budgetProfile);
        $budgetProfile->load(['categories', 'transactions']);
        return response()->json($budgetProfile);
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

        return response()->json($budgetProfile);
    }

    public function destroy(BudgetProfile $budgetProfile)
    {
        $this->authorize('delete', $budgetProfile);
        $budgetProfile->delete();

        return response()->json(['message' => 'Budget profile deleted successfully']);
    }
}
