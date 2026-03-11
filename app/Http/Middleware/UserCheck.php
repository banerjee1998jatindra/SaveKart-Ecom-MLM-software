<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class UserCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        if ($user->hasRole('User')) {
            if ($user->membership_status == 'active') {
                return $next($request);
            } else {
                return redirect()->route('user-dashboard.orders')->with('warning', 'Please activate your membership.');
            }
        }
        return redirect()->route('dashboard')->with('error', 'Access denied. User area only.');
    }
}
