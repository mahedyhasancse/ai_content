<?php

namespace App\Http\Controllers;

use App\Models\Platform;
use App\Models\Post;
use App\Models\SubscriptionPlan;
use App\Models\UserSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Super admin redirects to super admin dashboard
        if ($user->isSuperAdmin()) {
            return redirect()->route('super-admin.dashboard');
        }

        $subscription = $user->activeSubscription;
        $plan = $subscription?->plan;
        $availablePlatforms = $plan?->platforms ?? collect();
        $posts = $user->posts()->with('platform')->latest()->take(10)->get();
        $postsCount = $user->posts()->count();
        $remainingPosts = $subscription ? max(0, $plan->post_limit - $subscription->posts_generated) : 0;

        return view('dashboard.index', compact('subscription', 'plan', 'availablePlatforms', 'posts', 'postsCount', 'remainingPosts'));
    }

    public function changeLanguage(Request $request)
    {
        $request->validate([
            'language' => 'required|in:en,ar',
        ]);

        $user = Auth::user();
        $user->update(['language' => $request->language]);
        app()->setLocale($request->language);

        return back()->with('success', __('messages.language_changed'));
    }
}
