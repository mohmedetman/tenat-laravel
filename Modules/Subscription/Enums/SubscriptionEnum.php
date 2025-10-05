<?php

namespace Modules\Subscription\Enums;

enum SubscriptionEnum
{
    //DURATION
    const MONTH = 1;
    const THREE_MONTHS = 2;
    const SIX_MONTHS = 3;
    const NINE_MONTHS = 4;
    const YEAR = 5;

    public static function getDurations(): array
    {
        return [
            self::MONTH,
            self::THREE_MONTHS,
            self::SIX_MONTHS,
            self::NINE_MONTHS,
            self::YEAR,
        ];
    }
}
