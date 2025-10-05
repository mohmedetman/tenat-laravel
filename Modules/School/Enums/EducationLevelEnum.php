<?php
namespace Modules\School\Enums;

enum EducationLevelEnum
{
    const KINDERGARTEN = 1;
    const PRIMARY = 2;
    const PREPARATORY = 3;
    const SECONDARY = 4;

    public static function getAvailable(): array
    {
        return [
            self::KINDERGARTEN,
            self::PRIMARY,
            self::PREPARATORY,
            self::SECONDARY,
        ];
    }

    public static function getLevels(): array
    {
        return [
            self::KINDERGARTEN => 'kindergarten',
            self::PRIMARY => 'primary',
            self::PREPARATORY => 'preparatory',
            self::SECONDARY => 'secondary',
        ];
    }

    public static function getLevelName(int $level): string
    {
        return self::getLevels()[$level] ?? 'Unknown';
    }

}
