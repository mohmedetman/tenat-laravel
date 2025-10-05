<?php
namespace Modules\SmsMessage\Enums;

enum SmsMessageTypeEnum
{
    const SMS = 1;
    const EMAIL = 2;

    public static function getAvailableTypes(): array
    {
        return [
            self::SMS,
            self::EMAIL,
        ];
    }

    public static function getTypeName(string $type)
    {
        return match ($type) {
            'SMS' => self::SMS,
            'Email' => self::EMAIL,
            default => 'Unknown',
        };
    }
}
