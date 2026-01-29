@extends('layouts.app')

@section('title', __('dashboard'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('welcome') }}, {{ auth()->user()->name }}</h1>
    </div>

    @if($subscription)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-crown text-yellow-500 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">{{ __('plan') }}</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $plan->name }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-file-alt text-blue-500 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">{{ __('remaining_posts') }}</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $remainingPosts }} / {{ $plan->post_limit }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-chart-line text-green-500 text-2xl"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">{{ __('posts_generated') }}</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $postsCount }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg mb-6">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">{{ __('available_platforms') }}</h2>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    @forelse($availablePlatforms as $platform)
                        <div class="text-center p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                            <i class="{{ $platform->icon }} text-2xl mb-2"></i>
                            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $platform->name }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400">{{ __('no_platforms_available') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    @else
        <div class="bg-yellow-50 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4 mb-6">
            <p class="text-yellow-800 dark:text-yellow-200">{{ __('need_subscription') }}</p>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ __('recent_posts') }}</h2>
                <a href="{{ route('posts.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    {{ __('generate_post') }}
                </a>
            </div>
            @forelse($posts as $post)
                <div class="border-b border-gray-200 dark:border-gray-700 py-4">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ $post->platform->name }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ Str::limit($post->content ?? $post->title ?? $post->user_request, 100) }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-2">{{ $post->created_at->diffForHumans() }}</p>
                        </div>
                        <a href="{{ route('posts.show', $post->id) }}" class="text-indigo-600 hover:text-indigo-500 text-sm">
                            {{ __('view') }}
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 dark:text-gray-400 text-center py-8">{{ __('no_posts') }}</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
