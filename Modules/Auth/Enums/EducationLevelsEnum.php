<?php

namespace Modules\Auth\Enums;

enum EducationLevelsEnum
{
    const KINDERGATEN = 0;

    const PRIMARY = 1;

    const PREPARATORY = 2;

    const SECONDARY = 3;

    public static function getSchoolLevels()
    {
        return [
            self::KINDERGATEN,
            self::PRIMARY,
            self::PREPARATORY,
            self::SECONDARY,
        ];
    }
}
