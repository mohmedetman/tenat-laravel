<?php

namespace Modules\Tenant\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Tenant\Exceptions\TenantException;

class CheckTenantExistMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!tenant()) {
            TenantException::requestTenantNotExists();
        }
        return $next($request);
    }
}
