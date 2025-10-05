<?php
namespace Modules\Tenant\Repositories\Contracts;

use Illuminate\Support\Collection;

interface TenantRepositoryInterface
{
    public function getAllTenants(): Collection;
    public function cacheTenants(Collection $tenants): void;
    public function getAllCached(): Collection;
    public function forgetCachedTenants(): void;
    public function refresh(): void;
}
