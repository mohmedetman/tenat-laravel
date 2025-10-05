<?php
namespace Modules\ModelParent\Helpers;
use Modules\Role\Abstracts\PermissionDefinition;
class ModelParentPermissionDefinition extends PermissionDefinition
{
    public static function permissions(): array
    {
        return [
            'parent' => self::generatePermissionsArray(),
        ];
    }
}
