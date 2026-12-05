<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Shows the site in the visitor's chosen language (English or Kiswahili):
 * from ?lang=, then their session, then their cookie.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $available = config('app.locales_available', ['en', 'sw']);
        $locale = collect([$request->query('lang'), $request->session()->get('locale'), $request->cookie('locale')])
            ->first(fn ($value) => is_string($value) && in_array($value, $available, true));

        if ($locale) {
            App::setLocale($locale);
            if ($request->query('lang') === $locale) {
                $request->session()->put('locale', $locale);
            }
        }

        return $next($request);
    }
}
