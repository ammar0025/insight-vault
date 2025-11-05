@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Budget Profile</h1>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('budget-profiles.update', $budgetProfile) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" id="name" name="name" value="{{ $budgetProfile->name }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                    <select id="type" name="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="personal" {{ $budgetProfile->type === 'personal' ? 'selected' : '' }}>Personal</option>
                        <option value="family" {{ $budgetProfile->type === 'family' ? 'selected' : '' }}>Family</option>
                        <option value="business" {{ $budgetProfile->type === 'business' ? 'selected' : '' }}>Business</option>
                    </select>
                </div>

                <div>
                    <label for="monthly_budget_limit" class="block text-sm font-medium text-gray-700">Monthly Budget Limit</label>
                    <input type="number" step="0.01" id="monthly_budget_limit" name="monthly_budget_limit" value="{{ $budgetProfile->monthly_budget_limit }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ $budgetProfile->description }}</textarea>
                </div>

                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ $budgetProfile->is_active ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-600">Active</span>
                    </label>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('budget-profiles.show', $budgetProfile) }}" class="mr-2 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Update Budget Profile
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
