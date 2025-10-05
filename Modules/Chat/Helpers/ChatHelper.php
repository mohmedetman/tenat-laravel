<?php

namespace Modules\Chat\Helpers;

use App\Models\User;

class ChatHelper
{
    public static function userModel(): string
    {
        return User::class;
    }
}
