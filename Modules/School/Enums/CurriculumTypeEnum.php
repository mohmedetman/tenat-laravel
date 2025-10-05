<?php
namespace Modules\School\Enums;

enum CurriculumTypeEnum
{
    const AMERICAN = 1;
    const EGYPTIAN = 2;
    const IGCSE = 3;
    const IB = 4;
    const GERMAN = 5;

    public static function getAvailable(): array
    {
        return [
            self::AMERICAN,
            self::EGYPTIAN,
            self::IGCSE,
            self::IB,
            self::GERMAN,
        ];
    }

    public static function getCurriculumTypes(): array
    {
        return [
            self::AMERICAN => 'American',
            self::EGYPTIAN => 'Egyptian',
            self::IGCSE => 'IGCSE',
            self::IB => 'International Baccalaureate',
            self::GERMAN => 'German',
        ];
    }

    public static function getCurriculumName(int $curriculum): string
    {
        return self::getCurriculumTypes()[$curriculum] ?? 'Unknown';
    }

}
