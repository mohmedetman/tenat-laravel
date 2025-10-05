<?php

namespace Modules\Tenant\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Tenant\Helpers\TenantHelper;

class ForceAdminAsCurrentTenant
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        TenantHelper::setAdminAsCurrentTenant();

        return $next($request);
    }
}
