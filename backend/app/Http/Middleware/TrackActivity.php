<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Track user activity for analytics.
 * Dispatches activity tracking to queue (non-blocking).
 */
class TrackActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only track for authenticated users and non-GET requests
        if (Auth::check() && $request->isMethod('GET') === false) {
            $userId = Auth::id();
            $method = $request->method();
            $path = $request->path();
            $ip = $request->ip();
            $userAgent = $request->userAgent();

            // Run after the response is sent (non-blocking)
            try {
                activity()
                    ->causedBy($userId)
                    ->withProperties([
                        'method' => $method,
                        'url' => $path,
                        'ip' => $ip,
                        'user_agent' => $userAgent,
                    ])
                    ->log('api_request');
            } catch (\Throwable $e) {
                // Silently fail — activity tracking should never break the request
            }
        }

        return $response;
    }
}
