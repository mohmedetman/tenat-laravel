<?php

namespace Modules\Tenant\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\ModelParent\Models\ParentStudent;
use Modules\School\Models\School;
use Spatie\Multitenancy\Models\Tenant;

class TenantModel extends Tenant
{
    use HasFactory;

    protected $table = 'tenants';
    const KEY = 'X-System-Id';
    const DEFAULT_VALUE = 'NABIH'; // For Landlord

    protected $fillable = [
        'name',
        'database',
        'domain',
        'settings',
        'is_active',
        'system_number',
    ];

    public static function current(): null|static
    {
        $containerKey = config('multitenancy.current_tenant_container_key');

        if (! app()->has($containerKey)) {
            return null;
        }

        return app($containerKey);
    }

    public function school()
    {
        return $this->hasOne(School::class, 'tenant_id');
    }
    public function parentStudents()
    {
        return $this->hasMany(ParentStudent::class, 'tenant_id');
    }
}
