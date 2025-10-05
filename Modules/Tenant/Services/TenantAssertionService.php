<?php

namespace Modules\Tenant\Services;

use App\Exceptions\ValidationErrorsException;
use Modules\Tenant\Helpers\TenantCacheHelper;

class TenantAssertionService
{
    public static function systemNumberExists(string $systemNumber, $ignoredId = null, string $errorKey = 'system_number')
    {
        $tenant = TenantCacheHelper::getAllTenants()
            ->where('system_number', $systemNumber)
            ->when(!is_null($ignoredId), fn($collection) => $collection->where('id', '!=', $ignoredId))
            ->first();

        if($tenant)
        {
            throw new ValidationErrorsException([
                $errorKey => translate_error_message('system_number', 'exists'),
            ]);
        }
    }
}
