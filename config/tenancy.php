<?php

declare(strict_types=1);

use App\Models\Site;
use Stancl\Tenancy\Bootstrappers\QueueTenancyBootstrapper;
use Stancl\Tenancy\Database\Models\Domain;

/*
|--------------------------------------------------------------------------
| stancl/tenancy (single-database mode)
|--------------------------------------------------------------------------
|
| Every brand ("site") shares this app's one database; rows carry a site_id.
| Sites are identified by domain in App\Http\Middleware\IdentifySite and
| their settings are applied by App\Tenancy\ApplySiteConfig. Day-to-day
| switches live in config/sites.php; this file is the package's own config.
|
*/

return [
    'tenant_model' => Site::class,

    // Site ids are chosen by hand (e.g. "default", "brandb"), never generated.
    'id_generator' => null,

    'domain_model' => Domain::class,

    // Not used: no part of the app runs outside a site.
    'central_domains' => [],

    // No database, cache or filesystem switching. Queued jobs remember the
    // site that dispatched them and run with its settings.
    'bootstrappers' => [
        QueueTenancyBootstrapper::class,
    ],

    'database' => [
        // null: the app's default connection.
        'central_connection' => null,
    ],

    'features' => [],

    // The package's tenant asset route is not used.
    'routes' => false,
];
