<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckApiToken
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->bearerToken() !== config('services.api.token')) {
            abort(401, 'Unauthorized');
        }

        return $next($request);
    }
}
