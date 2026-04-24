<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            $gym = $user->gym;

            // If user belongs to a gym, check its subscription
            if ($gym && $gym->subscription_ends_at && $gym->subscription_ends_at->isPast()) {
                // Allow owners to see billing page (placeholder) or logout
                if (!$request->is('admin/billing') && !$request->is('admin/logout')) {
                    return response()->view('errors.subscription-expired', [], 403);
                }
            }
        }

        return $next($request);
    }
}
