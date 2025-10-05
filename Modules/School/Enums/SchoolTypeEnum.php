<?php
namespace Modules\School\Enums;

enum SchoolTypeEnum
{
    const PRIVATE = 1;
    const INTERNATIONAL = 2;
    const GOVERNMENT = 3;
    const LANGUAGE = 4;

    public static function getAvailable(): array
    {
        return [
            self::PRIVATE,
            self::INTERNATIONAL,
            self::GOVERNMENT,
            self::LANGUAGE,
        ];
    }
    public static function getTypes(): array
    {
        return [
            self::PRIVATE => 'private',
            self::INTERNATIONAL => 'international',
            self::GOVERNMENT => 'government',
            self::LANGUAGE => 'languages',
        ];
    }

    public static function getTypeName(int $type): string
    {
        return self::getTypes()[$type] ?? 'Unknown';
    }
}
