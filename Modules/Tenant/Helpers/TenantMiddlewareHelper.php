<?php

namespace Modules\Tenant\Helpers;

use Modules\Tenant\Http\Middleware\CheckTenantActivation;
// use Modules\Tenant\Http\Middleware\ForceAdminAsCurrentTenant;
use Modules\Tenant\Http\Middleware\LandlordCheckMiddleware;
use Modules\Tenant\Http\Middleware\TenantCheckMiddleware;

class TenantMiddlewareHelper
{
    public static function toArray()
    {
        return [
            // 'make_current_tenant_as_admin' => ForceAdminAsCurrentTenant::class,
            'landlord_check' => LandlordCheckMiddleware::class,
            'tenant_check' => TenantCheckMiddleware::class,
        ];
    }
    public static function getMiddlewares()
    {
        return [
            CheckTenantActivation::class,
        ];
    }
}
