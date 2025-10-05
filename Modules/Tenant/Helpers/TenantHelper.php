<?php

namespace Modules\Tenant\Helpers;

use Closure;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PDO;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Modules\Tenant\Enums\TenantEnum;
use Modules\Tenant\Models\TenantModel as Tenant;
use Modules\Tenant\Models\TenantModel;

class TenantHelper
{
    public static function getTenantDBFacade(): Connection
    {
        return Tenant::checkCurrent() ? self::getTenantConnection() : self::getLandlordConnection();
    }
    public static function getLandlordDBFacade(): Connection
    {
        return self::getLandlordConnection();
    }
    public static function getTenantConnection(): Connection
    {
        return DB::connection(config('multitenancy.tenant_database_connection_name'));
    }
    public static function getLandlordConnection(): Connection
    {
        return DB::connection(config('multitenancy.landlord_database_connection_name'));
    }

    public static function getRootDatabasePDO(): PDO
    {
        $config = config('database.connections.mysql');

        return new PDO(
            "mysql:host={$config['host']};port={$config['port']};charset={$config['charset']}",
            env('DB_ROOT_USERNAME'),
            env('DB_ROOT_PASSWORD')
        );
    }

    public static function generateDatabaseName(string $identifier): string
    {
        return 'tenant_' . Str::slug($identifier, '_') . '_' . Str::random(5);
    }

    public static function runSchema(string $type = 'both', ?string $tableName = null, Closure $callback): void
    {
        $types = ['landlord', 'tenant', 'both'];

        if (!in_array($type, $types, true)) {
            throw new InvalidArgumentException("Invalid type '{$type}'. Must be one of: " . implode(', ', $types));
        }

        if ($type === 'landlord' || $type === 'both') {
            self::runLandlordSchema($tableName, $callback);
        }

        if ($type === 'tenant' || $type === 'both') {
            if (! is_null(Tenant::current())) {
                self::runTenantSchema($tableName, $callback);
            }
        }
    }
    public static function runLandlordSchema($tableName = null, Closure $callback)
    {
        if (is_null(Tenant::current())) {
            return self::createSchema(
                Schema::connection(config('multitenancy.landlord_database_connection_name')),
                $tableName,
                $callback
            );
        }
    }
    public static function runTenantSchema($tableName = null, Closure $callback)
    {
        return self::createSchema(
            Schema::connection(config('multitenancy.tenant_database_connection_name')),
            $tableName,
            $callback
        );
    }
    private static function createSchema($connection, $tableName, Closure $callback)
    {
        $connection->create($tableName, $callback);
    }
    public static function deleteTenant(Tenant $tenant)
    {
        self::getRootDatabasePDO()->exec("DROP DATABASE IF EXISTS {$tenant->database}");
        $tenant->delete();
    }
    public static function generateSystemNumber(): string
    {
        $number = random_int(1111, 9999);
        $exists = self::getLandlordDBFacade()->table('tenants')->where('system_number', $number)->exists();
        if ($exists) {
            return self::generateSystemNumber();
        }
        return $number;
    }
    public static function getTenant()
    {
        return TenantModel::current();
    }
    public static function execute($tenantId, Closure $closure): mixed
    {
        $tenant = TenantCacheHelper::getById($tenantId);
        $tenant->makeCurrent();
        $data = $closure();
        TenantModel::forgetCurrent();
        $data['tenant_id'] = $tenantId;
        return $data;
    }
    public static function executeForTnant($tenantId, Closure $closure): mixed
    {
        if (!$tenantId) {
            return  self::executeForLandlord($closure);
        } else {
            $tenant = TenantCacheHelper::getById($tenantId);
        }

        if (!$tenant) {
            $tenant = TenantCacheHelper::getById(TenantEnum::getAdminTenantId());
        }
        $tenant->makeCurrent();
        $data = $closure();
        TenantModel::forgetCurrent();
        return $data;
    }
    public static function setAdminAsCurrentTenant(): void
    {
        TenantCacheHelper::getAllTenants()->where('id', TenantEnum::getAdminTenantId())->first()->makeCurrent();
    }
    public static function setCustomAsCurrentTenant($id)
    {
        TenantCacheHelper::getAllTenants()->where('id', $id)->firstOrFail()->makeCurrent();
    }
    public static function executeForLandlord(Closure $closure): mixed
    {
        $oldTenant = TenantModel::current();
        TenantModel::forgetCurrent();
        $data = $closure();
        if ($oldTenant) {
            $oldTenant->makeCurrent();
        }
        return $data;
    }
}
