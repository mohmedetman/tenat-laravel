<?php

namespace Modules\Tenant\Traits;

use Modules\Tenant\Helpers\TenantHelper;
use Spatie\Multitenancy\Concerns\UsesMultitenancyConfig;
use Spatie\Multitenancy\Models\Tenant;

trait TenantSwitcher
{
    use UsesMultitenancyConfig;
    public function getConnectionName()
    {
        return Tenant::checkCurrent() ? $this->tenantDatabaseConnectionName() : $this->landlordDatabaseConnectionName();
    }
}
