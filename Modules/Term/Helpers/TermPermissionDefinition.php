<?php
namespace Modules\Term\Helpers;
use Modules\Role\Abstracts\PermissionDefinition;
class TermPermissionDefinition extends PermissionDefinition
{
    public static function permissions(): array
    {
        return [
            'term' => self::generatePermissionsArray(['all', 'delete', 'store']),
        ];
    }
}
