<?php

namespace Modules\Tenant\Models;

use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;
use Modules\Tenant\Traits\TenantSwitcher;

class PersonalAccessToken extends SanctumPersonalAccessToken
{
    use TenantSwitcher;
}
