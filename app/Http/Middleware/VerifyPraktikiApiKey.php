<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyPraktikiApiKey
{
    /**
     * Ελέγχει το κλειδί του praktiki (header X-API-Key).
     *
     * Το κλειδί διαβάζεται από το config, ώστε να δουλεύει και με
     * `php artisan config:cache`.
     */
    public function handle(Request $request, Closure $next)
    {
        $expected = (string) config('services.praktiki.key');

        if ($expected === '') {
            return response()->json([
                'error' => 'PRAKTIKI_API_KEY is not configured.',
            ], 503);
        }

        $provided = (string) $request->header('X-API-Key', '');

        if (!hash_equals($expected, $provided)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
