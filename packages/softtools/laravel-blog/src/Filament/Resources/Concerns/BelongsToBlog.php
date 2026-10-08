<?php

namespace SoftTools\Blog\Filament\Resources\Concerns;

use Filament\Facades\Filament;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;
use SoftTools\Blog\Filament\BlogPlugin;
use UnitEnum;

/**
 * Shared by every blog resource: the plugin's navigation group, and the
 * plugin's authorize() callback applied on top of any model policies.
 */
trait BelongsToBlog
{
    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return BlogPlugin::current()?->getNavigationGroup() ?? 'Blog';
    }

    public static function getAuthorizationResponse(string|UnitEnum $action, ?Model $record = null): Response
    {
        $plugin = BlogPlugin::current();

        if ($plugin && ! $plugin->isAuthorized(Filament::auth()->user())) {
            return Response::deny();
        }

        return parent::getAuthorizationResponse($action, $record);
    }
}
