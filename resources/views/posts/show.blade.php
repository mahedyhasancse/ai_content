@extends('layouts.app')

@section('title', __('post_details'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <div class="mb-4">
            <a href="{{ route('posts.index') }}" class="text-indigo-600 hover:text-indigo-500 text-sm">
                ← {{ __('back_to_posts') }}
            </a>
        </div>

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                {{ $post->platform->name }} - {{ __('consultant_advice') }}
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $post->created_at->format('M d, Y H:i') }}</p>
        </div>

        <div class="space-y-6">
            @if($post->content)
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ __('recommended_content') }}</h2>
                    <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg">
                        <p class="text-gray-900 dark:text-white whitespace-pre-wrap">{{ $post->content }}</p>
                    </div>
                </div>
            @endif

            @if($post->suggestions)
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ __('strategic_suggestions') }}</h2>
                    <div class="bg-blue-50 dark:bg-blue-900/30 p-4 rounded-lg border-l-4 border-blue-500">
                        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $post->suggestions }}</p>
                    </div>
                </div>
            @endif

            @if($post->topic_suggestions)
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ __('topic_and_conversion_ideas') }}</h2>
                    <div class="bg-green-50 dark:bg-green-900/30 p-4 rounded-lg border-l-4 border-green-500">
                        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $post->topic_suggestions }}</p>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @if($post->keywords)
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ __('keywords') }}</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($post->keywords as $keyword)
                                <span class="bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200 px-3 py-1 rounded-full text-sm">{{ $keyword }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($post->tags)
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ __('tags') }}</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($post->tags as $tag)
                                <span class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 px-3 py-1 rounded-full text-sm">{{ $tag }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Handle old post types if they exist --}}
            @if($post->type === 'seo' || $post->type === 'google_ads')
                @if($post->title)
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ __('title_or_headline') }}</h2>
                        <p class="text-gray-900 dark:text-white">{{ $post->title }}</p>
                    </div>
                @endif
                @if($post->long_header)
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ __('long_header') }}</h2>
                        <p class="text-gray-900 dark:text-white">{{ $post->long_header }}</p>
                    </div>
                @endif
                @if($post->description)
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ __('description') }}</h2>
                        <p class="text-gray-700 dark:text-gray-300">{{ $post->description }}</p>
                    </div>
                @endif
                @if($post->conversion_suggestions)
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ __('conversion_suggestions') }}</h2>
                        <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg">
                            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $post->conversion_suggestions }}</p>
                        </div>
                    </div>
                @endif
            @endif
        </div>

        @if($post->user_request)
            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ __('original_request') }}</h2>
                <p class="text-gray-700 dark:text-gray-300">{{ $post->user_request }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
