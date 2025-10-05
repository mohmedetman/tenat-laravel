<?php

namespace Modules\PrivacyPolicy\Helpers;

use Modules\Role\Abstracts\PermissionDefinition;

class PrivacyPolicyPermissionDefinition extends PermissionDefinition
{
    public static function permissions(): array
    {
        return [
            'privacy_policies' => self::generatePermissionsArray(['all', 'delete', 'store']),
        ];
    }
}
