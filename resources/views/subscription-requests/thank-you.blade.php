@extends('layouts.app')

@section('title', __('messages.thank_you'))

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg p-8 text-center">
        <div class="mb-6">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 dark:bg-green-900">
                <svg class="h-8 w-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
            {{ __('messages.thank_you') }}
        </h1>

        <p class="text-lg text-gray-600 dark:text-gray-400 mb-6">
            {{ __('messages.subscription_request_received') }}
        </p>

        <p class="text-gray-500 dark:text-gray-500 mb-8">
            {{ __('messages.we_will_review_request') }}
        </p>

        <div class="space-y-4">
            <a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium transition">
                {{ __('messages.back_to_home') }}
            </a>
        </div>
    </div>
</div>
@endsection
