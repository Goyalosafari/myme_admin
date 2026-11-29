<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Temporary: records whether app requests carry a login token, so we know when
 * it is safe to start requiring one. Writes yes/no only - never the token, the
 * query string or any request data. Remove once the API requires login.
 */
class LogApiTokenPresence
{
    public function handle(Request $request, Closure $next)
    {
        try {
            Log::build([
                'driver' => 'daily',
                'path'   => storage_path('logs/token-check.log'),
                'days'   => 14,
            ])->info(sprintf(
                '%s %s token=%s client=%s',
                $request->method(),
                $request->route()?->uri() ?? 'unknown',
                $request->bearerToken() ? 'yes' : 'no',
                str_starts_with((string) $request->userAgent(), 'Dart/') ? 'app' : 'other'
            ));
        } catch (\Throwable $e) {
            // Logging must never break a request.
        }

        return $next($request);
    }
}
