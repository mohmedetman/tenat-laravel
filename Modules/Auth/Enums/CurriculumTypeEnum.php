<?php

namespace Modules\Auth\Enums;

enum CurriculumTypeEnum
{
    const AMERICAN = 0;

    const EGYPTIAN = 1;

    const IGCSE = 2;

    const IB = 3;

    const GERMAN = 4;

    public static function getCurriculumTypes()
    {
        return [
            self::AMERICAN,
            self::EGYPTIAN,
            self::IGCSE,
            self::IB,
            self::GERMAN,
        ];
    }
}
