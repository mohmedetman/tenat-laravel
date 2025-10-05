<?php

namespace Modules\SmsMessage\Helpers;

use Modules\Role\Abstracts\PermissionDefinition;

class SmsMessagePermissionHelper extends PermissionDefinition
{
    public static function permissions(): array
    {
        return [
            'sms_message' => self::generatePermissionsArray(['update', 'all', 'delete', 'show']),
        ];
    }
}
