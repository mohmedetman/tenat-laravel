<?php

namespace Modules\Tenant\Http\Middleware;

use App\Traits\HttpResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTenantActivation
{
    use HttpResponse;
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $tenant = app(config('multitenancy.tenant_model'))->current();

        if (! $tenant?->is_active && ! is_null($tenant)) {
            return $this->errorResponse(
                null,
                Response::HTTP_FORBIDDEN,
                translate_error_message('school', 'frozen'),
            );
        }
        return $next($request);
    }
}
