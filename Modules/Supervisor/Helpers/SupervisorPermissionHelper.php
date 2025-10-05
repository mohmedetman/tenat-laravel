<?php
namespace Modules\Supervisor\Helpers;

use Modules\Role\Abstracts\PermissionDefinition;

class SupervisorPermissionHelper extends PermissionDefinition
{
    public static function permissions(): array
    {
        return [
            'supervisor' => self::generatePermissionsArray(),
        ];
    }

}
