<?php

namespace Modules\Calls\Enums;

enum CallStatusEnums
{
    const PENDING    = 1;
    const ASSIGNED   = 2;
    const ACCEPTED   = 3;
    const FINISHED   = 4;

    public static function getValues(): array
    {
        return [
            self::PENDING,
            self::ASSIGNED,
            self::ACCEPTED,
            self::FINISHED,
        ];
    }
    public static function getAvailableValues(): array
    {
        return [
            self::ACCEPTED,
            self::FINISHED,
        ];
    }
}
