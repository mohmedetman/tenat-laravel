<?php

namespace Modules\Tenant\Helpers;

use BadMethodCallException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Modules\Tenant\Exceptions\TenantException;
use Modules\Tenant\Models\TenantModel as Tenant;
use Modules\Tenant\Repositories\Contracts\TenantRepositoryInterface;
use Spatie\Multitenancy\TenantCollection;

class TenantCacheHelper
{
    public const CACHE_KEY = '_tenants';
    public const CACHE_TTL = 86400; // 24 hours
    protected static $cachingRepository;
    public function __construct(private TenantRepositoryInterface $cacheRepository)
    {
        self::$cachingRepository = $cacheRepository;
    }

    public static function __callStatic($method, $arguments)
    {
        self::setCachePrefix();

        if (method_exists(__CLASS__, $method)) {
            return forward_static_call_array([__CLASS__, $method], $arguments);
        }

        throw new BadMethodCallException("Static method $method does not exist");
    }

    public static function getAllTenants()
    {
        if (!self::$cachingRepository) {
            // Fallback: resolve from container if not initialized
            self::$cachingRepository = app()->make(TenantRepositoryInterface::class);
        }

        return self::$cachingRepository->getAllTenants();
    }

    public static function setTenants(?iterable $tenants = null): void
    {
        $tenants = $tenants ?? Tenant::all();

        Cache::forget(self::CACHE_KEY);
        Cache::put(
            self::CACHE_KEY,
            $tenants instanceof \Traversable ? collect($tenants) : $tenants,
            self::CACHE_TTL
        );
        // Ensure TenantCollection is updated
        // app(TenantCollection::class)->forgetCachedTenants();
    }

    public static function getById($tenantId): Tenant
    {
        $tenant = self::getAllTenants()->firstWhere('id', $tenantId);

        if (!$tenant) {
            TenantException::noTenantSet();
        }
        return $tenant;
    }

    public static function refresh(): void
    {
        Artisan::call('optimize:clear');
        self::setTenants();
    }

    public static function clear(): void
    {
        Cache::forget(self::CACHE_KEY);
        app(TenantCollection::class)->forgetCachedTenants();
    }

    private static function setCachePrefix(): void
    {
        // Only set if not already configured
        if (config('cache.prefix') !== 'landlord_cache') {
            config(['cache.prefix' => 'landlord_cache']);
        }
    }
}
