<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Super admin bypasses subscription check
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        $subscription = $user->activeSubscription;

        if (!$subscription) {
            return redirect()->route('dashboard')
                ->with('error', __('You need an active subscription to access this feature.'));
        }

        if (!$subscription->canGeneratePost()) {
            return redirect()->route('dashboard')
                ->with('error', __('You have reached your post generation limit or your subscription has expired.'));
        }

        return $next($request);
    }
}
