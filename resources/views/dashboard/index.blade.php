@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    @if($budgetProfile)
        <div class="mb-6">
            <label for="budget_profile" class="block text-sm font-medium text-gray-700 mb-2">Select Budget Profile:</label>
            <select id="budget_profile" onchange="window.location.href='?budget_profile='+this.value" class="block w-64 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @foreach($budgetProfiles as $profile)
                    <option value="{{ $profile->id }}" {{ $profile->id == $budgetProfile->id ? 'selected' : '' }}>
                        {{ $profile->name }} ({{ ucfirst($profile->type) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="text-2xl font-bold text-green-600">${{ number_format(collect($analytics['spending_by_category'] ?? [])->sum('amount'), 2) }}</div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Expenses</dt>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="text-2xl font-bold text-blue-600">{{ $budgetProfile->monthly_budget_limit ? '$' . number_format($budgetProfile->monthly_budget_limit, 2) : 'N/A' }}</div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Monthly Budget</dt>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <a href="{{ route('transactions.create', ['budget_profile' => $budgetProfile->id]) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Add Transaction
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($analytics && isset($analytics['spending_by_category']))
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Spending by Category</h3>
                <canvas id="categoryChart" width="400" height="200"></canvas>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Monthly Trends</h3>
                <canvas id="trendsChart" width="400" height="200"></canvas>
            </div>

            <script>
                // Category Chart
                const categoryData = @json($analytics['spending_by_category']);
                const ctx1 = document.getElementById('categoryChart').getContext('2d');
                new Chart(ctx1, {
                    type: 'doughnut',
                    data: {
                        labels: categoryData.map(item => item.category),
                        datasets: [{
                            data: categoryData.map(item => item.amount),
                            backgroundColor: ['#EF4444', '#3B82F6', '#10B981', '#F59E0B', '#8B5CF6', '#EC4899']
                        }]
                    }
                });

                // Trends Chart
                const trendsData = @json($analytics['monthly_trends']);
                const ctx2 = document.getElementById('trendsChart').getContext('2d');
                new Chart(ctx2, {
                    type: 'line',
                    data: {
                        labels: trendsData.map(item => item.month),
                        datasets: [{
                            label: 'Income',
                            data: trendsData.map(item => item.income),
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)'
                        }, {
                            label: 'Expense',
                            data: trendsData.map(item => item.expense),
                            borderColor: '#EF4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)'
                        }, {
                            label: 'Net',
                            data: trendsData.map(item => item.net),
                            borderColor: '#3B82F6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)'
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            </script>
        @endif
    @else
        <div class="bg-white shadow rounded-lg p-6 text-center">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Welcome to InsightVault!</h2>
            <p class="text-gray-600 mb-6">Get started by creating your first budget profile.</p>
            <a href="{{ route('budget-profiles.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Create Budget Profile
            </a>
        </div>
    @endif
</div>
@endsection
