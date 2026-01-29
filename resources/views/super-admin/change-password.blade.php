@extends('layouts.app')

@section('title', __('change_password'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('super-admin.users') }}" class="text-indigo-600 hover:text-indigo-500 text-sm mb-4 inline-block">
            ← {{ __('back_to_users') }}
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('change_password') }}: {{ $user->name }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">{{ $user->email }}</p>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <form action="{{ route('super-admin.update-password', $user->id) }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    {{ __('new_password') }}
                </label>
                <input type="password" id="password" name="password" required minlength="8" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="{{ __('enter_new_password') }}">
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    {{ __('password_min_length') }}
                </p>
                @error('password')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    {{ __('confirm_password') }}
                </label>
                <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="{{ __('confirm_new_password') }}">
                @error('password_confirmation')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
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

            <div class="bg-yellow-50 dark:bg-yellow-900/30 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4 mb-6">
                <p class="text-yellow-800 dark:text-yellow-200 text-sm">
                    <strong>{{ __('warning') }}:</strong> {{ __('password_change_warning') }}
                </p>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('super-admin.users') }}" class="bg-gray-300 dark:bg-gray-600 hover:bg-gray-400 dark:hover:bg-gray-700 text-gray-800 dark:text-gray-200 px-6 py-2 rounded-md text-sm font-medium">
                    {{ __('cancel') }}
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md text-sm font-medium">
                    {{ __('update_password') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
