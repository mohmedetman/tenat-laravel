<?php
namespace Modules\School\Helpers;
use Modules\Role\Abstracts\PermissionDefinition;
class SchoolPermissionHelper extends PermissionDefinition
{
    public static function permissions(): array
    {
        return [
            'school' => self::generatePermissionsArray(additionalPermissions:['approve']),
        ];
    }
}

