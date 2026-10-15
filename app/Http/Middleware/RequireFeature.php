<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 404s pages of a feature the current site has switched off:
 * ->middleware('feature:affiliates') checks config('affiliates.enabled').
 */
class RequireFeature
{
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        abort_unless((bool) config("{$feature}.enabled"), 404);

        return $next($request);
    }
}
