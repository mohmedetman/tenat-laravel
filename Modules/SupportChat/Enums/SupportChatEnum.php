<?php

namespace Modules\SupportChat\Enums;

use App\Models\User;
use Modules\Auth\Enums\UserTypeEnum;

enum SupportChatEnum
{
    public static function isCustomer(?User $user = null): bool
    {
        $user = $user ?: auth()->user();

        return in_array($user->type, self::supportChatCustomers());
    }

    public static function supportChatCustomers(): array
    {
        return [
            // UserTypeEnum::ADMIN,
            // UserTypeEnum::ADMIN_EMPLOYEE,
            UserTypeEnum::PARENT,
            UserTypeEnum::SUPERVISOR,
        ];
    }
}
