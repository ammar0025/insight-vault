@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Transaction Details</h1>
        <div class="flex space-x-2">
            <a href="{{ route('transactions.edit', $transaction) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $transaction->description }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Type</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ ucfirst($transaction->type) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Amount</dt>
                <dd class="mt-1 text-sm font-bold {{ $transaction->type === 'income' ? 'text-green-600' : 'text-red-600' }}">
                    {{ $transaction->type === 'income' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Category</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $transaction->category ? $transaction->category->name : 'Uncategorized' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Transaction Date</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $transaction->transaction_date->format('M d, Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Payment Method</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $transaction->payment_method ?? 'N/A' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Budget Profile</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $transaction->budgetProfile->name }}</dd>
            </div>
            @if($transaction->is_recurring)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Recurring Transaction</dt>
                    <dd class="mt-1 text-sm text-gray-900">Yes</dd>
                </div>
            @endif
        </dl>
    </div>
</div>
@endsection
