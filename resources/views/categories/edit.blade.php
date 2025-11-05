@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Category</h1>

    <div class="bg-white shadow rounded-lg p-6">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" id="name" name="name" value="{{ $category->name }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                    <select id="type" name="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="income" {{ $category->type === 'income' ? 'selected' : '' }}>Income</option>
                        <option value="expense" {{ $category->type === 'expense' ? 'selected' : '' }}>Expense</option>
                    </select>
                </div>

                <div>
                    <label for="color" class="block text-sm font-medium text-gray-700">Color (Hex)</label>
                    <input type="color" id="color" name="color" value="{{ $category->color }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label for="budget_limit" class="block text-sm font-medium text-gray-700">Budget Limit (Optional)</label>
                    <input type="number" step="0.01" id="budget_limit" name="budget_limit" value="{{ $category->budget_limit }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('categories.index', $category->budgetProfile) }}" class="mr-2 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Update Category
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
