<?php

namespace Modules\Tenant\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Modules\Tenant\Repositories\Contracts\TenantRepositoryInterface;
use Modules\Tenant\Models\TenantModel as Tenant;
use Spatie\Multitenancy\TenantCollection;

class TenantRepository implements TenantRepositoryInterface
{
    private const CACHE_KEY = 'tenants';
    private const CACHE_TTL = 86400;

    public function __construct(
        private Tenant $tenantModel,
        private TenantCollection $tenantCollection
    ) {}

    public function getAllTenants(): Collection
    {
        return $this->getAllCached();
    }
    public function getAllCached(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Tenant::all();
        });
    }

    public function refresh(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->getAllCached();
    }

    public function cacheTenants(Collection $tenants): void
    {
        $this->tenantCollection->setTenants($tenants);
    }

    public function forgetCachedTenants(): void
    {
        $this->tenantCollection->forgetCachedTenants();
    }
}
