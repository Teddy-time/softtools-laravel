<?php

namespace App\Http\Middleware;

use App\Tenancy\Sites;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * In multi-site mode, sends GET requests on another of the site's domains to
 * the host of its APP_URL, so each page is indexed on one host only. Only
 * redirects to a domain the site itself owns, so a stale APP_URL can never
 * send visitors elsewhere. Webhooks and form posts are left alone.
 */
class RedirectToCanonicalHost
{
    public function __construct(protected Sites $sites) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->sites->multiSite()
            || ! config('seo.redirect_to_canonical_host')
            || ! in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $appUrl = parse_url((string) config('app.url'));
        $host = strtolower((string) ($appUrl['host'] ?? ''));

        if ($host === '' || $host === strtolower($request->getHost())) {
            return $next($request);
        }

        $ownsHost = $this->sites->current()->domains()->where('domain', $host)->exists();

        if (! $ownsHost) {
            return $next($request);
        }

        $target = ($appUrl['scheme'] ?? $request->getScheme()).'://'.$host
            .(isset($appUrl['port']) ? ':'.$appUrl['port'] : '')
            .$request->getRequestUri();

        return redirect()->away($target, 301);
    }
}
