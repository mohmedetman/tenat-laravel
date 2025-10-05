<?php

namespace Modules\Advertisement\Enums;

use App\Models\User;
use Modules\ModelParent\Models\ModelParent;
use Modules\School\Models\School;

enum AdvertisementEnum
{
    // Duration
    const DAILY = 1;
    const WEEKLY = 2;
    const MONTHLY = 3;

    // Media
    const IMAGE = 'image';

    // Models
    const SCHOOL = School::class;
    const PARENT = ModelParent::class;
    const LANDLORD = User::class;

    public static function getDuration()
    {
        return [
            self::DAILY,
            self::WEEKLY,
            self::MONTHLY
        ];
    }
}
