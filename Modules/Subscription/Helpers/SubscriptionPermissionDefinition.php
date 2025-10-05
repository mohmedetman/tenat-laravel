<?php
namespace Modules\Subscription\Helpers;
use Modules\Role\Abstracts\PermissionDefinition;
class SubscriptionPermissionDefinition extends PermissionDefinition
{
    public static function permissions(): array
    {
        return [
            'package_subscription' => self::generatePermissionsArray(),
            'subscription' => self::generatePermissionsArray(),
        ];
    }
}
