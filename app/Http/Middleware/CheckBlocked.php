<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckBlocked
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if ($user && $user->is_blocked) {
            // Allow the user to proceed if they are going to the blocked or appeal routes, or logging out
            if (!$request->routeIs('blocked') && !$request->routeIs('blocked.appeal') && !$request->routeIs('logout')) {
                return redirect()->route('blocked');
            }
        }

        return $next($request);
    }
}
