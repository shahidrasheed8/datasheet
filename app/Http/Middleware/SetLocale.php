<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Use the language the visitor chose, kept in a cookie.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->cookie('locale');

        if (is_string($locale) && array_key_exists($locale, config('locales'))) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
