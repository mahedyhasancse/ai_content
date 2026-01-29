<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('messages.ai_content_generator') }} - {{ config('app.name', 'AI Content Generator') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600">
                        {{ config('app.name', 'AI Content') }}
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('subscription-requests.create') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                        {{ __('messages.request_subscription') }}
                    </a>
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                        {{ __('messages.login') }}
                    </a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        {{ __('messages.register') }}
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-6">
                {{ __('messages.ai_powered_content_generation') }}
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-indigo-100">
                {{ __('messages.create_engaging_content_for_all_social_media_platforms') }}
            </p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('register') }}" class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold text-lg hover:bg-gray-100 transition">
                    {{ __('messages.get_started') }}
                </a>
                <a href="{{ route('subscription-requests.create') }}" class="bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold text-lg hover:bg-indigo-800 transition">
                    {{ __('messages.request_subscription') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">
                {{ __('messages.why_choose_us') }}
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-robot text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('messages.ai_powered') }}</h3>
                    <p class="text-gray-600">{{ __('messages.advanced_ai_technology') }}</p>
                </div>
                <div class="text-center p-6">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-globe text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('messages.multi_platform') }}</h3>
                    <p class="text-gray-600">{{ __('messages.support_for_10_social_platforms') }}</p>
                </div>
                <div class="text-center p-6">
                    <div class="bg-pink-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-language text-pink-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('messages.bilingual') }}</h3>
                    <p class="text-gray-600">{{ __('messages.english_and_arabic_support') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Platforms Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">
                {{ __('messages.supported_platforms') }}
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
                @php
                    $platforms = [
                        ['name' => 'Facebook', 'icon' => 'fab fa-facebook', 'color' => 'text-blue-600'],
                        ['name' => 'Twitter', 'icon' => 'fab fa-twitter', 'color' => 'text-blue-400'],
                        ['name' => 'Instagram', 'icon' => 'fab fa-instagram', 'color' => 'text-pink-600'],
                        ['name' => 'LinkedIn', 'icon' => 'fab fa-linkedin', 'color' => 'text-blue-700'],
                        ['name' => 'Snapchat', 'icon' => 'fab fa-snapchat', 'color' => 'text-yellow-500'],
                        ['name' => 'Pinterest', 'icon' => 'fab fa-pinterest', 'color' => 'text-red-600'],
                        ['name' => 'TikTok', 'icon' => 'fab fa-tiktok', 'color' => 'text-black'],
                        ['name' => 'Mastodon', 'icon' => 'fab fa-mastodon', 'color' => 'text-purple-600'],
                        ['name' => 'Reddit', 'icon' => 'fab fa-reddit', 'color' => 'text-orange-600'],
                        ['name' => 'Tumblr', 'icon' => 'fab fa-tumblr', 'color' => 'text-blue-800'],
                    ];
                @endphp
                @foreach($platforms as $platform)
                    <div class="text-center p-6 bg-white rounded-lg shadow hover:shadow-lg transition">
                        <i class="{{ $platform['icon'] }} {{ $platform['color'] }} text-4xl mb-3"></i>
                        <p class="text-gray-700 font-medium">{{ $platform['name'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center text-gray-900 mb-12">
                {{ __('messages.subscription_plans') }}
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($plans as $plan)
                    <div class="bg-white border-2 border-gray-200 rounded-lg p-8 hover:border-indigo-500 transition {{ $plan->name === 'Advanced' ? 'border-indigo-500 ring-2 ring-indigo-500' : '' }}">
                        <div class="text-center mb-6">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $plan->name }}</h3>
                            <div class="text-4xl font-bold text-indigo-600 mb-4">
                                ${{ number_format($plan->price, 2) }}
                                <span class="text-lg text-gray-500">/month</span>
                            </div>
                        </div>
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>{{ $plan->post_limit }} {{ __('messages.posts_per_month') }}</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>{{ $plan->platforms->count() }} {{ __('messages.platforms') }}</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>{{ __('messages.seo_content_generation') }}</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                <span>{{ __('messages.google_ads_support') }}</span>
                            </li>
                        </ul>
                        <a href="{{ route('subscription-requests.create', ['plan' => $plan->id]) }}" class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                            {{ __('messages.request_plan') }}
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-indigo-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-6">{{ __('messages.ready_to_get_started') }}</h2>
            <p class="text-xl mb-8 text-indigo-100">{{ __('messages.join_thousands_of_users') }}</p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('register') }}" class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold text-lg hover:bg-gray-100 transition">
                    {{ __('messages.create_account') }}
                </a>
                <a href="{{ route('subscription-requests.create') }}" class="bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold text-lg hover:bg-indigo-800 transition">
                    {{ __('messages.request_subscription') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">{{ config('app.name', 'AI Content') }}</h3>
                    <p class="text-gray-400">{{ __('messages.ai_powered_content_generation_platform') }}</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">{{ __('messages.quick_links') }}</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white">{{ __('messages.home') }}</a></li>
                        <li><a href="{{ route('subscription-requests.create') }}" class="hover:text-white">{{ __('messages.request_subscription') }}</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white">{{ __('messages.login') }}</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white">{{ __('messages.register') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">{{ __('messages.contact') }}</h3>
                    <p class="text-gray-400">{{ __('messages.support_email') }}: support@example.com</p>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} {{ config('app.name', 'AI Content Generator') }}. {{ __('messages.all_rights_reserved') }}.</p>
                <p class="mt-2">
                    {{ __('messages.developed_by') }} 
                    <a href="https://mhsoftware.com" target="_blank" class="text-indigo-400 hover:text-indigo-300 font-semibold">
                        MH Software
                    </a>
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
