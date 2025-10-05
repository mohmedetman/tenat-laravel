<?php

namespace Modules\Student\Enums;

enum StudentEnum
{
    //media
    const AVATAR = 'avatar';
    const RECORD = 'record';

    //AGE STAGE
    const PRIMARY_STAGE = 1;
    const SECONDARY_STAGE = 2;
    const PREPARATORY_STAGE = 3;


    public static function getStages(): array
    {
        return [
            self::PRIMARY_STAGE,
            self::SECONDARY_STAGE,
            self::PREPARATORY_STAGE,
        ];
    }
}
