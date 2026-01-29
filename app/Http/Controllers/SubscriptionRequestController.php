<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Models\SubscriptionRequest;
use App\Models\User;
use App\Models\UserSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SubscriptionRequestController extends Controller
{
    public function create(Request $request)
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();
        $selectedPlanId = $request->get('plan');
        return view('subscription-requests.create', compact('plans', 'selectedPlanId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'nullable|string|max:1000',
        ]);

        $subscriptionRequest = SubscriptionRequest::create([
            'user_id' => Auth::id(),
            'subscription_plan_id' => $request->subscription_plan_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return redirect()->route('subscription-requests.thank-you')
            ->with('success', __('messages.subscription_request_submitted'));
    }

    public function thankYou()
    {
        return view('subscription-requests.thank-you');
    }

    // Admin methods
    public function index()
    {
        $this->authorize('viewAny', SubscriptionRequest::class);
        
        $requests = SubscriptionRequest::with(['plan', 'user', 'approver'])
            ->latest()
            ->paginate(20);

        return view('subscription-requests.index', compact('requests'));
    }

    public function show(SubscriptionRequest $subscriptionRequest)
    {
        $this->authorize('view', $subscriptionRequest);
        
        $subscriptionRequest->load(['plan', 'user', 'approver']);
        $plans = SubscriptionPlan::where('is_active', true)->get();
        
        return view('subscription-requests.show', compact('subscriptionRequest', 'plans'));
    }

    public function approve(Request $request, SubscriptionRequest $subscriptionRequest)
    {
        $this->authorize('update', $subscriptionRequest);

        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($subscriptionRequest, $request) {
            // Update request status
            $subscriptionRequest->update([
                'status' => 'approved',
                'admin_notes' => $request->admin_notes,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            // Find or create user account
            $user = $subscriptionRequest->user;
            
            if (!$user) {
                // Check if user exists by email
                $user = User::where('email', $subscriptionRequest->email)->first();
                
                if (!$user) {
                    // Create new user account
                    $password = Str::random(12); // Generate random password
                    $user = User::create([
                        'name' => $subscriptionRequest->name,
                        'email' => $subscriptionRequest->email,
                        'password' => Hash::make($password),
                        'role' => 'admin',
                        'language' => 'en',
                    ]);
                    
                    // Store password in admin notes for reference
                    $subscriptionRequest->update([
                        'admin_notes' => ($request->admin_notes ?? '') . "\n\nAccount Created. Password: " . $password,
                    ]);
                } else {
                    // Update existing user name if different
                    if ($user->name !== $subscriptionRequest->name) {
                        $user->update(['name' => $subscriptionRequest->name]);
                    }
                }
                
                // Link request to user
                $subscriptionRequest->update(['user_id' => $user->id]);
            }

            // Deactivate existing subscriptions
            UserSubscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->update(['status' => 'cancelled']);

            // Create new subscription
            UserSubscription::create([
                'user_id' => $user->id,
                'subscription_plan_id' => $subscriptionRequest->subscription_plan_id,
                'posts_generated' => 0,
                'start_date' => now(),
                'end_date' => now()->addMonth(), // 1 month subscription
                'status' => 'active',
            ]);
        });

        return redirect()->route('subscription-requests.index')
            ->with('success', __('messages.subscription_request_approved'));
    }

    public function reject(Request $request, SubscriptionRequest $subscriptionRequest)
    {
        $this->authorize('update', $subscriptionRequest);

        $request->validate([
            'admin_notes' => 'required|string|max:1000',
        ]);

        $subscriptionRequest->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes,
            'approved_by' => Auth::id(),
        ]);

        return redirect()->route('subscription-requests.index')
            ->with('success', __('messages.subscription_request_rejected'));
    }

    public function updateAccount(Request $request, SubscriptionRequest $subscriptionRequest)
    {
        $this->authorize('update', $subscriptionRequest);

        if (!$subscriptionRequest->user) {
            return back()->with('error', __('messages.user_account_not_found'));
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $subscriptionRequest->user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'subscription_plan_id' => 'nullable|exists:subscription_plans,id',
            'reset_posts' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            $userData = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $subscriptionRequest->user->update($userData);

            // Update subscription request if name or email changed
            if ($subscriptionRequest->name !== $request->name || $subscriptionRequest->email !== $request->email) {
                $subscriptionRequest->update([
                    'name' => $request->name,
                    'email' => $request->email,
                ]);
            }

            // Update subscription plan if changed
            if ($request->filled('subscription_plan_id')) {
                $newPlanId = $request->subscription_plan_id;
                $currentSubscription = $subscriptionRequest->user->activeSubscription;

                // Only update if plan is different
                if (!$currentSubscription || $currentSubscription->subscription_plan_id != $newPlanId) {
                    // Deactivate existing subscriptions
                    UserSubscription::where('user_id', $subscriptionRequest->user->id)
                        ->where('status', 'active')
                        ->update(['status' => 'cancelled']);

                    // Create new subscription
                    UserSubscription::create([
                        'user_id' => $subscriptionRequest->user->id,
                        'subscription_plan_id' => $newPlanId,
                        'posts_generated' => $request->reset_posts ? 0 : ($currentSubscription?->posts_generated ?? 0),
                        'start_date' => now(),
                        'end_date' => now()->addMonth(),
                        'status' => 'active',
                    ]);

                    // Update subscription request plan
                    $subscriptionRequest->update([
                        'subscription_plan_id' => $newPlanId,
                    ]);
                }
            }

            DB::commit();

            return back()->with('success', __('messages.account_updated_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('messages.failed_to_update_account'));
        }
    }
}
