<?php

namespace SoftTools\Affiliates\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 404s the affiliate panel ("EnsureAffiliatesAreEnabled:panel", every page)
 * and the affiliate screens of the admin panel while config('affiliates.enabled')
 * is off. Checked per request, so an app serving several sites can run the
 * program on some of them only.
 */
class EnsureAffiliatesAreEnabled
{
    public function handle(Request $request, Closure $next, ?string $scope = null): Response
    {
        if (! config('affiliates.enabled') && ($scope === 'panel' || $this->isAffiliatesRoute($request))) {
            abort(404);
        }

        return $next($request);
    }

    protected function isAffiliatesRoute(Request $request): bool
    {
        return str_starts_with((string) $request->route()?->getActionName(), 'SoftTools\\Affiliates\\');
    }
}
