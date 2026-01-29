<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\SubscriptionPlan;
use App\Models\SubscriptionRequest;
use App\Models\User;
use App\Models\UserSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::where('role', 'admin')->count();
        $totalPosts = Post::count();
        $activeSubscriptions = UserSubscription::where('status', 'active')->count();
        $pendingRequests = SubscriptionRequest::where('status', 'pending')->count();
        
        $usersWithPosts = User::where('role', 'admin')
            ->withCount('posts')
            ->orderBy('posts_count', 'desc')
            ->take(10)
            ->get();

        $recentPosts = Post::with(['user', 'platform'])
            ->latest()
            ->take(10)
            ->get();

        $recentRequests = SubscriptionRequest::with(['plan', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('super-admin.dashboard', compact(
            'totalUsers',
            'totalPosts',
            'activeSubscriptions',
            'pendingRequests',
            'usersWithPosts',
            'recentPosts',
            'recentRequests'
        ));
    }

    public function users()
    {
        $users = User::where('role', 'admin')
            ->with(['activeSubscription.plan', 'posts'])
            ->withCount('posts')
            ->latest()
            ->paginate(20);

        return view('super-admin.users', compact('users'));
    }

    public function userPosts(User $user)
    {
        if ($user->isSuperAdmin()) {
            abort(403);
        }

        $posts = $user->posts()->with('platform')->latest()->paginate(20);
        $subscription = $user->activeSubscription;

        return view('super-admin.user-posts', compact('user', 'posts', 'subscription'));
    }

    public function showChangePlan(User $user)
    {
        if ($user->isSuperAdmin()) {
            abort(403);
        }

        $plans = SubscriptionPlan::where('is_active', true)->get();
        $currentSubscription = $user->activeSubscription;

        return view('super-admin.change-plan', compact('user', 'plans', 'currentSubscription'));
    }

    public function updatePlan(Request $request, User $user)
    {
        if ($user->isSuperAdmin()) {
            abort(403);
        }

        $request->validate([
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'reset_posts' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            // Deactivate existing active subscriptions
            UserSubscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->update(['status' => 'cancelled']);

            // Get the selected plan
            $plan = SubscriptionPlan::findOrFail($request->subscription_plan_id);

            // Create new subscription
            UserSubscription::create([
                'user_id' => $user->id,
                'subscription_plan_id' => $plan->id,
                'posts_generated' => $request->reset_posts ? 0 : ($user->activeSubscription?->posts_generated ?? 0),
                'start_date' => now(),
                'end_date' => now()->addMonth(), // 1 month subscription
                'status' => 'active',
            ]);

            DB::commit();

            return redirect()->route('super-admin.users')
                ->with('success', __('Plan changed successfully for :name', ['name' => $user->name]));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', __('Failed to change plan. Please try again.'));
        }
    }

    public function showChangePassword(User $user)
    {
        if ($user->isSuperAdmin()) {
            abort(403);
        }

        return view('super-admin.change-password', compact('user'));
    }

    public function updatePassword(Request $request, User $user)
    {
        if ($user->isSuperAdmin()) {
            abort(403);
        }

        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            return redirect()->route('super-admin.users')
                ->with('success', __('Password updated successfully for :name', ['name' => $user->name]));
        } catch (\Exception $e) {
            return back()->with('error', __('Failed to update password. Please try again.'));
        }
    }
}
