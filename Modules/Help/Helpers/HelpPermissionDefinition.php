<?php

namespace Modules\Help\Helpers;

use Modules\Role\Abstracts\PermissionDefinition;

class HelpPermissionDefinition extends PermissionDefinition
{
    public static function permissions(): array
    {
        return [
            'help' => static::generatePermissionsArray(['all','store','delete']),
        ];
    }
}
