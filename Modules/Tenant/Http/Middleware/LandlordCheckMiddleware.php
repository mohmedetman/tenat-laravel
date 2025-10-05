<?php

namespace Modules\Tenant\Http\Middleware;

use App\Traits\HttpResponse;
use Closure;
use Illuminate\Http\Request;
use Modules\Tenant\Models\TenantModel;
use Symfony\Component\HttpFoundation\Response;

class LandlordCheckMiddleware
{
    use HttpResponse;
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (! is_null(TenantModel::current())){
            return $this->unauthenticatedResponse(message: __('messages.cannot_access'));
        }
        return $next($request);
    }
}
