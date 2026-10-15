<?php

namespace App\Http\Middleware;

use App\Tenancy\Sites;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Serves each request as the site its domain belongs to (always the default
 * site in single-site mode). Runs globally, before routing, so sessions,
 * Filament panels and webhooks all see the site's settings.
 */
class IdentifySite
{
    public function __construct(protected Sites $sites) {}

    public function handle(Request $request, Closure $next): Response
    {
        $site = $this->sites->forHost($request->getHost());

        abort_if($site === null, 404);

        // Re-applied on every request so edited site settings take effect.
        tenancy()->end();
        $this->sites->use($site);

        return $next($request);
    }
}
