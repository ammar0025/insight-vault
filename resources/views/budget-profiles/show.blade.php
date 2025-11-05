@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ $budgetProfile->name }}</h1>
        <div class="flex space-x-2">
            <a href="{{ route('budget-profiles.edit', $budgetProfile) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <a href="{{ route('reports.monthly', ['budgetProfile' => $budgetProfile->id]) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Generate Report
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Profile Information</h3>
            <dl class="space-y-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Type</dt>
                    <dd class="text-sm text-gray-900">{{ ucfirst($budgetProfile->type) }}</dd>
                </div>
                @if($budgetProfile->monthly_budget_limit)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Monthly Budget Limit</dt>
                        <dd class="text-sm text-gray-900">${{ number_format($budgetProfile->monthly_budget_limit, 2) }}</dd>
                    </div>
                @endif
                @if($budgetProfile->description)
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Description</dt>
                        <dd class="text-sm text-gray-900">{{ $budgetProfile->description }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('transactions.create', ['budget_profile' => $budgetProfile->id]) }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center font-bold py-2 px-4 rounded">
                    Add Transaction
                </a>
                <a href="{{ route('categories.index', $budgetProfile) }}" class="block w-full bg-gray-600 hover:bg-gray-700 text-white text-center font-bold py-2 px-4 rounded">
                    Manage Categories
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Recent Transactions</h3>
        @if($budgetProfile->transactions->count() > 0)
            <ul class="divide-y divide-gray-200">
                @foreach($budgetProfile->transactions as $transaction)
                    <li class="py-3">
                        <div class="flex justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $transaction->description }}</p>
                                <p class="text-sm text-gray-500">{{ $transaction->transaction_date->format('M d, Y') }}</p>
                            </div>
                            <p class="text-sm font-medium {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $transaction->type === 'income' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                            </p>
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-gray-500">No transactions yet.</p>
        @endif
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Categories</h3>
        @if($budgetProfile->categories->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($budgetProfile->categories as $category)
                    <div class="border rounded-lg p-3" style="border-color: {{ $category->color }};">
                        <p class="font-medium">{{ $category->name }}</p>
                        <p class="text-sm text-gray-500">{{ ucfirst($category->type) }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">No categories yet. <a href="{{ route('categories.create', $budgetProfile) }}" class="text-blue-600 hover:text-blue-500">Create one</a></p>
        @endif
    </div>
</div>
@endsection
