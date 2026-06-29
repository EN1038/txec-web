<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    protected array $supported = ['th', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale') ?? session('locale', config('app.locale', 'th'));

        if (!in_array($locale, $this->supported)) {
            $locale = 'th';
        }

        App::setLocale($locale);
        session(['locale' => $locale]);
        URL::defaults(['locale' => $locale]);

        // Remove the 'locale' parameter so it's not passed to controllers
        if ($request->route()) {
            $request->route()->forgetParameter('locale');
        }

        return $next($request);
    }
}
