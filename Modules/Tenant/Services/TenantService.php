<?php

namespace Modules\Tenant\Services;

use Illuminate\Support\Facades\Artisan;
use Modules\Auth\Database\Seeders\AuthDatabaseSeeder;
use Modules\Tenant\Repositories\Contracts\TenantRepositoryInterface;
use Modules\Tenant\Exceptions\TenantException;
use Modules\Tenant\Helpers\TenantCacheHelper;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;
use Illuminate\Support\Str;

class TenantService
{
    public function __construct(
        private TenantRepositoryInterface $cacheRepository
    ) {}

    public function createTenant(array $data): TenantModel
    {
        return TenantHelper::getLandlordConnection()->transaction(function () use ($data) {
            // Create tenant record in landlord DB
            $tenant = TenantModel::create([
                'name' => Str::slug($data['name'], '_'),
                'domain' => Str::slug($data['name'], '-'),
                'database' => TenantHelper::generateDatabaseName($data['name']),
                'is_active' => $data['is_active'] ?? false,
                'system_number' => TenantHelper::generateSystemNumber(),
            ]);
            // Refresh cache
            $this->cacheRepository->refresh();

            return $tenant;
        });
    }

    public function getCurrentTenant(): TenantModel
    {
        $tenant = TenantModel::current();

        if (!$tenant) {
            throw TenantException::noTenantSet();
        }

        return $tenant;
    }

    public function executeForTenant(int $tenantId, callable $callback): mixed
    {
        $tenant = TenantCacheHelper::getById($tenantId);
        $tenant->makeCurrent();
        $result = $callback();
        TenantModel::forgetCurrent();

        return $result;
    }

    public function createTenantDatabase($tenant): void
    {
        TenantHelper::getTenantConnection()->transaction(function () use ($tenant) {
            $tenant->makeCurrent();
            info('***************** CURRENT TENANT ********************');
            // Create the database
            Artisan::call('db:create', [
                'name' => $tenant->database,
            ]);
            // run migrations
            Artisan::call('tenants:artisan', [
                'artisanCommand' => 'migrate --database=tenant --force --seed',
                '--tenant' => $tenant->id
            ]);
            $tenant->forgetCurrent();
        });
    }
}
