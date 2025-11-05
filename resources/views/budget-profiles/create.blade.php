@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Create Budget Profile</h1>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('budget-profiles.store') }}">
            @csrf

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" id="name" name="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                    <select id="type" name="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="personal">Personal</option>
                        <option value="family">Family</option>
                        <option value="business">Business</option>
                    </select>
                </div>

                <div>
                    <label for="monthly_budget_limit" class="block text-sm font-medium text-gray-700">Monthly Budget Limit (Optional)</label>
                    <input type="number" step="0.01" id="monthly_budget_limit" name="monthly_budget_limit" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Create Budget Profile
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
