<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  ...$guards
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // If user is authenticated and is admin, redirect to dashboard
                $user = Auth::guard($guard)->user();
                if ($user && $user->is_admin === true) {
                    return redirect()->route('admin.dashboard');
                }
                // Otherwise redirect to home
                return redirect()->route('home');
            }
        }

        return $next($request);
    }
}
