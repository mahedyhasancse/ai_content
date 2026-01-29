@extends('layouts.app')

@section('title', __('messages.subscription_request_details'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('subscription-requests.index') }}" class="text-indigo-600 hover:text-indigo-500 text-sm">
            ← {{ __('messages.back_to_requests') }}
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-6">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">{{ __('messages.subscription_request_details') }}</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.name') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $subscriptionRequest->name }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.email') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $subscriptionRequest->email }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.phone') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $subscriptionRequest->phone ?? __('messages.not_provided') }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.plan') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $subscriptionRequest->plan->name }} - ${{ number_format($subscriptionRequest->plan->price, 2) }}/month</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.status') }}</label>
                <div>
                    @if($subscriptionRequest->status === 'pending')
                        <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                            {{ __('messages.pending') }}
                        </span>
                    @elseif($subscriptionRequest->status === 'approved')
                        <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            {{ __('messages.approved') }}
                        </span>
                    @else
                        <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                            {{ __('messages.rejected') }}
                        </span>
                    @endif
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">{{ __('messages.created_at') }}</label>
                <p class="text-gray-900 dark:text-white">{{ $subscriptionRequest->created_at->format('M d, Y H:i') }}</p>
            </div>
        </div>

        @if($subscriptionRequest->message)
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">{{ __('messages.message') }}</label>
                <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg">
                    <p class="text-gray-900 dark:text-white">{{ $subscriptionRequest->message }}</p>
                </div>
            </div>
        @endif

        @if($subscriptionRequest->admin_notes)
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">{{ __('messages.admin_notes') }}</label>
                <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg">
                    <p class="text-gray-900 dark:text-white whitespace-pre-wrap">{{ $subscriptionRequest->admin_notes }}</p>
                    @if($subscriptionRequest->isApproved() && str_contains($subscriptionRequest->admin_notes, 'Password:'))
                        <div class="mt-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded">
                            <p class="text-sm text-yellow-800 dark:text-yellow-200">
                                <strong>{{ __('messages.account_created') }}:</strong> {{ __('messages.password_saved_in_notes') }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        @if($subscriptionRequest->isApproved() && $subscriptionRequest->user)
            <div class="mb-6">
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('messages.user_account') }}</label>
                    <button type="button" onclick="openEditAccountModal()" class="text-sm bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">
                        {{ __('messages.edit_account') }}
                    </button>
                </div>
                <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
                    <p class="text-gray-900 dark:text-white">
                        <strong>{{ __('messages.name') }}:</strong> {{ $subscriptionRequest->user->name }}<br>
                        <strong>{{ __('messages.email') }}:</strong> {{ $subscriptionRequest->user->email }}<br>
                        <strong>{{ __('messages.plan') }}:</strong> 
                        @if($subscriptionRequest->user->activeSubscription)
                            {{ $subscriptionRequest->user->activeSubscription->plan->name }} 
                            ({{ __('messages.posts_generated') }}: {{ $subscriptionRequest->user->activeSubscription->posts_generated }} / {{ $subscriptionRequest->user->activeSubscription->plan->post_limit }})
                        @else
                            <span class="text-gray-500">{{ __('messages.no_subscription') }}</span>
                        @endif
                        <br>
                        <strong>{{ __('messages.status') }}:</strong> 
                        @if($subscriptionRequest->user->activeSubscription)
                            <span class="text-green-600 dark:text-green-400">{{ __('messages.active') }}</span>
                        @else
                            <span class="text-gray-500">{{ __('messages.inactive') }}</span>
                        @endif
                    </p>
                </div>
            </div>
        @endif

        @if($subscriptionRequest->isPending() && (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin()))
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('messages.manage_request') }}</h2>
                
                <div class="space-y-4">
                    <form action="{{ route('subscription-requests.approve', $subscriptionRequest->id) }}" method="POST" class="inline">
                        @csrf
                        <div class="mb-4">
                            <label for="approve_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ __('messages.admin_notes') }} ({{ __('messages.optional') }})
                            </label>
                            <textarea id="approve_notes" name="admin_notes" rows="3" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white"></textarea>
                        </div>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            {{ __('messages.approve') }}
                        </button>
                    </form>

                    <form action="{{ route('subscription-requests.reject', $subscriptionRequest->id) }}" method="POST" class="inline ml-4">
                        @csrf
                        <div class="mb-4">
                            <label for="reject_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ __('messages.rejection_reason') }} <span class="text-red-500">*</span>
                            </label>
                            <textarea id="reject_notes" name="admin_notes" rows="3" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white"></textarea>
                        </div>
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            {{ __('messages.reject') }}
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>

@if($subscriptionRequest->isApproved() && $subscriptionRequest->user)
<!-- Edit Account Modal -->
<div id="editAccountModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="mt-3">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ __('messages.edit_account') }}</h3>
                <button onclick="closeEditAccountModal()" class="text-gray-400 hover:text-gray-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            @if(session('success'))
                <div class="mb-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-700 rounded-lg p-3">
                    <p class="text-green-800 dark:text-green-200 text-sm">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-lg p-3">
                    <p class="text-red-800 dark:text-red-200 text-sm">{{ session('error') }}</p>
                </div>
            @endif

            <form action="{{ route('subscription-requests.update-account', $subscriptionRequest->id) }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="edit_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('messages.name') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="edit_name" name="name" value="{{ $subscriptionRequest->user->name }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                </div>

                <div class="mb-4">
                    <label for="edit_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('messages.email') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="edit_email" name="email" value="{{ $subscriptionRequest->user->email }}" required class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                </div>

                <div class="mb-4">
                    <label for="edit_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('messages.new_password') }} ({{ __('messages.optional') }})
                    </label>
                    <input type="password" id="edit_password" name="password" minlength="8" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="{{ __('messages.leave_blank_to_keep_current') }}">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('messages.password_min_length') }}</p>
                </div>

                <div class="mb-4">
                    <label for="edit_password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('messages.confirm_password') }}
                    </label>
                    <input type="password" id="edit_password_confirmation" name="password_confirmation" minlength="8" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="{{ __('messages.confirm_new_password') }}">
                </div>

                <div class="mb-4 border-t border-gray-200 dark:border-gray-700 pt-4">
                    <label for="edit_subscription_plan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('messages.subscription_plan') }}
                    </label>
                    <select id="edit_subscription_plan" name="subscription_plan_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                        <option value="">{{ __('messages.keep_current_plan') }}</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" {{ $subscriptionRequest->user->activeSubscription && $subscriptionRequest->user->activeSubscription->subscription_plan_id === $plan->id ? 'selected' : '' }}>
                                {{ $plan->name }} - {{ __('messages.posts_per_month') }}: {{ $plan->post_limit }} - ${{ number_format($plan->price, 2) }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        {{ __('messages.select_plan_to_change') }}
                    </p>
                </div>

                <div class="mb-4">
                    <div class="flex items-center">
                        <input type="checkbox" id="edit_reset_posts" name="reset_posts" value="1" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="edit_reset_posts" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                            {{ __('messages.reset_posts_generated') }}
                        </label>
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        {{ __('messages.reset_posts_description') }}
                    </p>
                </div>

                @if($errors->any())
                    <div class="mb-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-lg p-3">
                        <ul class="list-disc list-inside text-red-800 dark:text-red-200 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeEditAccountModal()" class="bg-gray-300 dark:bg-gray-600 hover:bg-gray-400 dark:hover:bg-gray-700 text-gray-800 dark:text-gray-200 px-4 py-2 rounded-md text-sm font-medium">
                        {{ __('messages.cancel') }}
                    </button>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        {{ __('messages.update') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditAccountModal() {
    document.getElementById('editAccountModal').classList.remove('hidden');
}

function closeEditAccountModal() {
    document.getElementById('editAccountModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('editAccountModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditAccountModal();
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeEditAccountModal();
    }
});
</script>
@endif
@endsection
