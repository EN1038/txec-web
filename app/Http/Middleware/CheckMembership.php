<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMembership
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthenticated.'], 401);
            }
            return redirect()->guest('/login')->with('error', 'Please login to access exclusive content.');
        }

        if (auth()->user()->status !== 'active') {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Membership is not active.'], 403);
            }
            return redirect('/profile')->with('error', 'Your membership is currently not active.');
        }

        return $next($request);
    }
}
