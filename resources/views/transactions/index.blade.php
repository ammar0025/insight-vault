@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Transactions</h1>
        <a href="{{ route('transactions.create', ['budget_profile' => $budgetProfile->id]) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Add Transaction
        </a>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($transactions as $transaction)
                <li>
                    <a href="{{ route('transactions.show', $transaction) }}" class="block hover:bg-gray-50">
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <p class="text-sm font-medium text-gray-900 truncate">
                                        {{ $transaction->description }}
                                    </p>
                                    <span class="ml-2 text-xs text-gray-500">
                                        {{ $transaction->category ? $transaction->category->name : 'Uncategorized' }}
                                    </span>
                                </div>
                                <div class="ml-2 flex-shrink-0 flex">
                                    <p class="text-sm font-medium {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $transaction->type === 'income' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                                    </p>
                                </div>
                            </div>
                            <div class="mt-2 sm:flex sm:justify-between">
                                <div class="sm:flex">
                                    <p class="flex items-center text-sm text-gray-500">
                                        {{ $transaction->transaction_date->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </a>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-gray-500">
                    No transactions found. <a href="{{ route('transactions.create', ['budget_profile' => $budgetProfile->id]) }}" class="text-blue-600 hover:text-blue-500">Create one</a>
                </li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
