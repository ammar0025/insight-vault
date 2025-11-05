<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\BudgetProfile;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(BudgetProfile $budgetProfile)
    {
        $this->authorize('view', $budgetProfile);
        $categories = Category::where('budget_profile_id', $budgetProfile->id)->get();
        return view('categories.index', compact('budgetProfile', 'categories'));
    }

    public function create(BudgetProfile $budgetProfile)
    {
        $this->authorize('update', $budgetProfile);
        return view('categories.create', compact('budgetProfile'));
    }

    public function store(Request $request, BudgetProfile $budgetProfile)
    {
        $this->authorize('update', $budgetProfile);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'color' => 'nullable|string|max:7',
            'budget_limit' => 'nullable|numeric|min:0',
            'auto_categorization_rules' => 'nullable|array',
        ]);

        $budgetProfile->categories()->create($validated);

        return redirect()->route('categories.index', $budgetProfile)
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        $this->authorize('update', $category->budgetProfile);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $this->authorize('update', $category->budgetProfile);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'color' => 'nullable|string|max:7',
            'budget_limit' => 'nullable|numeric|min:0',
            'auto_categorization_rules' => 'nullable|array',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index', $category->budgetProfile)
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $this->authorize('update', $category->budgetProfile);
        $budgetProfile = $category->budgetProfile;
        $category->delete();

        return redirect()->route('categories.index', $budgetProfile)
            ->with('success', 'Category deleted successfully.');
    }
}
