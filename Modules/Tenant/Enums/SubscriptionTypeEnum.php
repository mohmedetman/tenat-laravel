<?php

namespace Modules\Tenant\Enums;

enum SubscriptionTypeEnum
{
    const YEARLY = 1;

    const HALF_YEAR = 2;

    const TRIAL = 3;

    public static function toArray(): array
    {
        return [
            self::YEARLY,
            self::HALF_YEAR,
            self::TRIAL,
        ];
    }
}
