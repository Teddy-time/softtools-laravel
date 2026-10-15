<?php

use App\Http\Middleware\AddRobotsHeader;
use App\Http\Middleware\CaptureAdClickIds;
use App\Http\Middleware\IdentifySite;
use App\Http\Middleware\RedirectToCanonicalHost;
use App\Http\Middleware\RequireFeature;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

$csrfExcept = array_values(array_filter(array_map(
    static function (string $name): string {
        $name = strtolower(trim($name));

        return $name !== '' ? $name.'/*' : '';
    },
    explode(',', (string) env('PAYMENT_PROVIDERS', 'polar'))
)));

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) use ($csrfExcept): void {
        // Local tunnels (ngrok) forward https requests as http; signed URLs only validate with the original scheme.
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);
        // Global and after TrustProxies, so the forwarded host picks the site.
        $middleware->append(IdentifySite::class);
        $middleware->append(RedirectToCanonicalHost::class);
        $middleware->append(AddRobotsHeader::class);
        $middleware->alias(['feature' => RequireFeature::class]);
        $middleware->validateCsrfTokens(except: $csrfExcept ?: ['polar/*']);
        $middleware->appendToGroup('web', CaptureAdClickIds::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
