<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BudgetProfile;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $budgetProfile = BudgetProfile::create([
            'user_id' => $user->id,
            'name' => 'Personal Budget',
            'type' => 'personal',
            'monthly_budget_limit' => 5000.00,
            'is_active' => true,
        ]);

        // Create default categories
        $expenseCategories = [
            ['name' => 'Food & Dining', 'color' => '#EF4444', 'rules' => [['keyword' => 'restaurant'], ['keyword' => 'food'], ['keyword' => 'grocery']]],
            ['name' => 'Transportation', 'color' => '#3B82F6', 'rules' => [['keyword' => 'gas'], ['keyword' => 'uber'], ['keyword' => 'taxi']]],
            ['name' => 'Utilities', 'color' => '#10B981', 'rules' => [['keyword' => 'electric'], ['keyword' => 'water'], ['keyword' => 'internet']]],
            ['name' => 'Entertainment', 'color' => '#F59E0B', 'rules' => [['keyword' => 'movie'], ['keyword' => 'concert'], ['keyword' => 'game']]],
        ];

        $incomeCategories = [
            ['name' => 'Salary', 'color' => '#10B981', 'rules' => [['keyword' => 'salary'], ['keyword' => 'payroll']]],
            ['name' => 'Freelance', 'color' => '#3B82F6', 'rules' => [['keyword' => 'freelance'], ['keyword' => 'contract']]],
        ];

        foreach ($expenseCategories as $cat) {
            Category::create([
                'budget_profile_id' => $budgetProfile->id,
                'name' => $cat['name'],
                'type' => 'expense',
                'color' => $cat['color'],
                'auto_categorization_rules' => $cat['rules'],
            ]);
        }

        foreach ($incomeCategories as $cat) {
            Category::create([
                'budget_profile_id' => $budgetProfile->id,
                'name' => $cat['name'],
                'type' => 'income',
                'color' => $cat['color'],
                'auto_categorization_rules' => $cat['rules'],
            ]);
        }
    }
}
