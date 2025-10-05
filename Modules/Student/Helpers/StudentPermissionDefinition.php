<?php
namespace Modules\Student\Helpers;
use Modules\Role\Abstracts\PermissionDefinition;
class StudentPermissionDefinition extends PermissionDefinition
{
    public static function permissions(): array
    {
        return [
            'student' => self::generatePermissionsArray(),
        ];
    }
}
