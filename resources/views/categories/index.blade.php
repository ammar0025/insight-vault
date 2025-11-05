@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Categories - {{ $budgetProfile->name }}</h1>
        <a href="{{ route('categories.create', $budgetProfile) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Create Category
        </a>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($categories as $category)
                <li>
                    <div class="px-4 py-4 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-4 h-4 rounded mr-3" style="background-color: {{ $category->color }};"></div>
                                <p class="text-sm font-medium text-gray-900">{{ $category->name }}</p>
                                <span class="ml-2 text-xs text-gray-500">{{ ucfirst($category->type) }}</span>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('categories.edit', $category) }}" class="text-blue-600 hover:text-blue-500">Edit</a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-500">Delete</button>
                                </form>
                            </div>
                        </div>
                        @if($category->budget_limit)
                            <p class="mt-2 text-sm text-gray-500">Budget Limit: ${{ number_format($category->budget_limit, 2) }}</p>
                        @endif
                    </div>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-gray-500">
                    No categories found. <a href="{{ route('categories.create', $budgetProfile) }}" class="text-blue-600 hover:text-blue-500">Create one</a>
                </li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
