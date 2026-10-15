<?php

namespace SoftTools\Blog\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 404s the blog's public pages and admin screens while config('blog.enabled')
 * is off. Checked per request, so an app serving several sites can switch the
 * blog on for some of them only.
 */
class EnsureBlogIsEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('blog.enabled') && $this->isBlogRoute($request)) {
            abort(404);
        }

        return $next($request);
    }

    protected function isBlogRoute(Request $request): bool
    {
        $route = $request->route();

        return $route !== null && (
            str_starts_with((string) $route->getName(), 'blog.')
            || str_starts_with($route->getActionName(), 'SoftTools\\Blog\\')
        );
    }
}
