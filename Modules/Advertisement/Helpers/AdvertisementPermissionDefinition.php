<?php

namespace Modules\Advertisement\Helpers;

use Modules\Role\Abstracts\PermissionDefinition;

class AdvertisementPermissionDefinition extends PermissionDefinition
{
    public static function permissions(): array
    {
        return [
            'advertisements' => static::generatePermissionsArray(),
        ];
    }
}
