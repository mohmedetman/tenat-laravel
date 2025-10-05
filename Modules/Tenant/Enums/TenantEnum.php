<?php

namespace Modules\Tenant\Enums;

use Spatie\Multitenancy\Models\Tenant;

enum TenantEnum
{
    private const ADMIN_TENANT_ID = 1;

    public static function isAdminTenant($tenant): bool
    {
        return $tenant instanceof Tenant
            ? self::isAdminTenantModel($tenant)
            : self::isAdminTenantId($tenant);
    }

    public static function isAdminTenantId($tenantId): bool
    {
        return $tenantId == self::ADMIN_TENANT_ID;
    }

    public static function isAdminTenantModel($tenant): bool
    {
        return self::isAdminTenantId($tenant->id);
    }

    public static function getAdminTenantId(): int
    {
        return self::ADMIN_TENANT_ID;
    }
}
