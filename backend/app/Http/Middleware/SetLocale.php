<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Set application locale based on Accept-Language header.
 * Defaults to Arabic (ar) as per RTL-First principle.
 */
class SetLocale
{
    protected array $supportedLocales = ['ar', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->header('Accept-Language', 'ar');

        // Extract the primary language tag (e.g., "en-US" → "en")
        $locale = substr($locale, 0, 2);

        if (! in_array($locale, $this->supportedLocales)) {
            $locale = 'ar';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
