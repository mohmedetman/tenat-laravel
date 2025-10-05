<?php

namespace Modules\Tenant\Http\Middleware;

use Illuminate\Http\Request;
use Modules\Tenant\Models\TenantModel;
use Modules\Tenant\Repositories\Contracts\TenantRepositoryInterface;
use Spatie\Multitenancy\Exceptions\NoCurrentTenant;
use Spatie\Multitenancy\TenantFinder\TenantFinder;
use Spatie\Multitenancy\Contracts\IsTenant;
use Spatie\Multitenancy\Models\Tenant;

class CustomFinderTenant extends TenantFinder
{
    public function __construct(private TenantRepositoryInterface $cacheRepository) {}
    /**
     * Handle an incoming request.
     */
    public function findForRequest(Request $request): Tenant|IsTenant|null
    {
        $request = $request ?: request();
        if (app()->environment('local') && $request->is('telescope*')) {
            return null;
        }
        if ($request->isMethod('OPTIONS')) {
            return null;
        }

        $systemNumber = $request->header(TenantModel::KEY);
        if (! $systemNumber) {
            throw new NoCurrentTenant();
        }
        if ($systemNumber === TenantModel::DEFAULT_VALUE) {
            return null;
        }
        $tenant = $this->cacheRepository->getAllCached()
            ?->filter(fn($tenant) => $tenant->id == $systemNumber)
            ->first();
        if (! $tenant) {
            throw new NoCurrentTenant();
        }
        return $tenant;
    }
}
