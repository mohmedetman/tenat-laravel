<?php

namespace Modules\Term\Enum;


class TermEnum
{
    const CONDITION  = 1;
    const PURCHASE = 2;

    public static function getAvailable()
    {
        return [
            self::CONDITION,
            self::PURCHASE,
        ];
    }
}
