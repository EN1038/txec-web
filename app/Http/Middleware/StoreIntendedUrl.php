<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StoreIntendedUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Only trigger on GET requests for specific routes
        if ($request->isMethod('GET') && ($request->routeIs('login') || $request->routeIs('txec.register'))) {
            if ($request->has('redirect')) {
                // If an explicit redirect URL is provided in the query string
                session(['url.intended' => $request->query('redirect')]);
            } else {
                $previous = url()->previous();
                $baseUrl = url('/');
                
                // Only store if the previous URL is from our own app
                if (str_starts_with($previous, $baseUrl)) {
                    // Ensure the previous URL is not another auth page
                    $isAuthPage = str_contains($previous, '/login') || 
                                  str_contains($previous, '/register') || 
                                  str_contains($previous, '/password');
                                  
                    if (!$isAuthPage) {
                        session(['url.intended' => $previous]);
                    }
                }
            }
        }

        return $next($request);
    }
}
