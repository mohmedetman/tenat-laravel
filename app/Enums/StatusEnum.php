<?php
namespace App\Enums;

enum StatusEnum {
    const ACTIVE = 1;
    const INACTIVE = 0;
    const PENDING = 2;
    const REJECTED = 3;

    public static function getStatus(): array
    {
        return [
            self::ACTIVE,
            self::INACTIVE,
            self::PENDING,
            self::REJECTED
        ];
    }
    public static function getToggle(): array
    {
        return [
            self::ACTIVE,
            self::INACTIVE
        ];
    }
}
