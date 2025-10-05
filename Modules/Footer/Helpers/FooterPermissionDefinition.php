<?php
namespace Modules\Footer\Helpers;
use Modules\Role\Abstracts\PermissionDefinition;
class FooterPermissionDefinition extends PermissionDefinition
{
    public static function permissions(): array
    {
        return [
            'footer' => self::generatePermissionsArray(['all', 'delete', 'store']),
        ];
    }
}
