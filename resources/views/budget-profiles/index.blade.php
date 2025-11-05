@extends('layouts.app')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Budget Profiles</h1>
        <a href="{{ route('budget-profiles.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Create Budget Profile
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($budgetProfiles as $profile)
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900">{{ $profile->name }}</h3>
                <p class="text-sm text-gray-500 mt-1">{{ ucfirst($profile->type) }}</p>
                @if($profile->monthly_budget_limit)
                    <p class="text-sm text-gray-700 mt-2">Budget: ${{ number_format($profile->monthly_budget_limit, 2) }}</p>
                @endif
                <div class="mt-4 flex space-x-2">
                    <a href="{{ route('budget-profiles.show', $profile) }}" class="text-blue-600 hover:text-blue-500">View</a>
                    <a href="{{ route('budget-profiles.edit', $profile) }}" class="text-gray-600 hover:text-gray-500">Edit</a>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500">No budget profiles yet. <a href="{{ route('budget-profiles.create') }}" class="text-blue-600 hover:text-blue-500">Create one</a></p>
            </div>
        @endforelse
    </div>
</div>
@endsection
