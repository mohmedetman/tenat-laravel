<?php

use Illuminate\Support\Facades\Broadcast;
use Modules\Auth\Enums\AuthEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\SupportChat\Enums\SupportChatEnum;

Broadcast::channel('support-chat', function ($user) {
    return in_array(
        UserTypeEnum::getUserType($user),
        [UserTypeEnum::ADMIN_EMPLOYEE, UserTypeEnum::ADMIN]
    )
        && $user->status;
});

Broadcast::channel('support-chat.{userId}', function ($user, $userId) {
    return
        in_array(UserTypeEnum::getUserType($user), SupportChatEnum::supportChatCustomers())
        && $user->id == $userId
        && $user->{AuthEnum::VERIFIED_AT}
        && $user->status;
});
