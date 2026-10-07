<?php

namespace SoftTools\Affiliates\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use SoftTools\Affiliates\Models\Affiliate;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps affiliates who are not (yet) approved on the application status page.
 * Auth routes (logout, profile, email verification) stay reachable.
 */
class EnsureAffiliateIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $affiliate = Filament::auth()->user();

        if (! $affiliate instanceof Affiliate || $affiliate->isApproved()) {
            return $next($request);
        }

        $panelId = Filament::getCurrentOrDefaultPanel()->getId();

        if ($request->routeIs("filament.{$panelId}.auth.*", "filament.{$panelId}.application-status")) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403);
        }

        return redirect()->route("filament.{$panelId}.application-status");
    }
}
