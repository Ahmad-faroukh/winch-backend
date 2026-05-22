<?php

namespace App\Presentations\ControllPanel\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

class ThrottleValidRequestsMiddleware
{
    public function handle($request, Closure $next)
    {
        $key = $this->throttleKey($request);

        // If already throttled, block (For API requests)
        if (RateLimiter::tooManyAttempts($key, 1)) {
            $retryAfter = RateLimiter::availableIn($key);
            return response()->json([
                'message' => 'Too many attempts. Please try again in ' . ceil($retryAfter / 60) . ' minute(s).'
            ], 429);
        }

        // If already throttled, block (For Web requests)
//        if (RateLimiter::tooManyAttempts($key, 1)) {
//            $retryAfter = RateLimiter::availableIn($key);
//            return Redirect::back()->withErrors([
//                'error' => 'Too many attempts. Please try again in ' . ceil($retryAfter / 60) . ' minute(s).',
//            ]);
//        }

        // Let the request through
        $response = $next($request);

        // Only apply throttle if validation passed (not 422 For API requests)
        if ($response->getStatusCode() !== Response::HTTP_UNPROCESSABLE_ENTITY) {
            RateLimiter::hit($key, 60); // 300 seconds = 5 minutes
        }

        // Only apply throttle if validation passed (not 302 For Web requests)
//        if ($response->getStatusCode() !== Response::HTTP_FOUND) {
//            RateLimiter::hit($key, 300); // 300 seconds = 5 minutes
//        }

        return $response;
    }

    protected function throttleKey($request)
    {
        return $_SERVER["HTTP_CF_CONNECTING_IP"] ?? ($request->getClientIps()[0] ?? $request->ip());
    }
}
