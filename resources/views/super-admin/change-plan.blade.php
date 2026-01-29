@extends('layouts.app')

@section('title', __('change_plan'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('super-admin.users') }}" class="text-indigo-600 hover:text-indigo-500 text-sm mb-4 inline-block">
            ← {{ __('back_to_users') }}
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('change_plan') }}: {{ $user->name }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">{{ $user->email }}</p>
    </div>

    @if($currentSubscription)
        <div class="bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-6">
            <h2 class="text-lg font-semibold text-blue-900 dark:text-blue-200 mb-2">{{ __('current_subscription') }}</h2>
            <p class="text-blue-800 dark:text-blue-300">
                <strong>{{ __('plan') }}:</strong> {{ $currentSubscription->plan->name }}<br>
                <strong>{{ __('posts_generated') }}:</strong> {{ $currentSubscription->posts_generated }} / {{ $currentSubscription->plan->post_limit }}<br>
                <strong>{{ __('start_date') }}:</strong> {{ $currentSubscription->start_date->format('M d, Y') }}<br>
                <strong>{{ __('end_date') }}:</strong> {{ $currentSubscription->end_date ? $currentSubscription->end_date->format('M d, Y') : __('no_end_date') }}
            </p>
        </div>
    @else
        <div class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4 mb-6">
            <p class="text-yellow-800 dark:text-yellow-200">{{ __('no_active_subscription') }}</p>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <form action="{{ route('super-admin.update-plan', $user->id) }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="subscription_plan_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    {{ __('select_new_plan') }}
                </label>
                <select id="subscription_plan_id" name="subscription_plan_id" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                    <option value="">{{ __('select_plan') }}</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" {{ $currentSubscription && $currentSubscription->subscription_plan_id === $plan->id ? 'selected' : '' }}>
                            {{ $plan->name }} - {{ __('posts_per_month') }}: {{ $plan->post_limit }} - ${{ number_format($plan->price, 2) }}
                        </option>
                    @endforeach
                </select>
                @error('subscription_plan_id')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <div class="flex items-center">
                    <input type="checkbox" id="reset_posts" name="reset_posts" value="1" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <label for="reset_posts" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                        {{ __('reset_posts_generated') }}
                    </label>
                </div>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    {{ __('reset_posts_description') }}
                </p>
            </div>

            @if(session('success'))
                <div class="mb-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 rounded-lg p-4">
                    <p class="text-green-800 dark:text-green-200">{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-lg p-4">
                    <ul class="list-disc list-inside text-red-800 dark:text-red-200">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex justify-end space-x-3">
                <a href="{{ route('super-admin.users') }}" class="bg-gray-300 dark:bg-gray-600 hover:bg-gray-400 dark:hover:bg-gray-700 text-gray-800 dark:text-gray-200 px-6 py-2 rounded-md text-sm font-medium">
                    {{ __('cancel') }}
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md text-sm font-medium">
                    {{ __('update_plan') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
