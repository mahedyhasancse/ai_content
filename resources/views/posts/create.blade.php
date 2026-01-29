@extends('layouts.app')

@section('title', __('create_post'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">{{ __('create_post') }}</h1>

        <form action="{{ route('posts.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="platform_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    {{ __('select_platform') }}
                </label>
                <select id="platform_id" name="platform_id" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                    <option value="">{{ __('select_platform') }}</option>
                    @foreach($availablePlatforms as $platform)
                        <option value="{{ $platform->id }}">{{ $platform->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="user_request" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    {{ __('your_request') }}
                </label>
                <textarea id="user_request" name="user_request" rows="6" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="{{ __('describe_what_you_want_to_create') }}"></textarea>
            </div>

            @if($errors->any())
                <div class="mb-4 text-red-600 text-sm">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md text-sm font-medium">
                    {{ __('generate') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
