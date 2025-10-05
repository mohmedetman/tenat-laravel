<?php

namespace Modules\Auth\Enums;

enum UserStatusEnum
{
    const ACTIVE = 1;
    const INACTIVE = 0;

    public static function getStatus()
    {
        return [
            self::ACTIVE,
            self::INACTIVE
        ];
    }
}
