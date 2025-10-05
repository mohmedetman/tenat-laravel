<?php

namespace Modules\Auth\Enums;

enum SchoolTypeEnum
{
    const GOVERNMENT = 0;

    const PRIVATE = 1;

    const INTERNATIONAL = 2;

    const LANGUAGES = 3;

    public static function getSchoolTypes()
    {
        return [
            self::GOVERNMENT,
            self::PRIVATE,
            self::INTERNATIONAL,
            self::LANGUAGES,
        ];
    }
}
