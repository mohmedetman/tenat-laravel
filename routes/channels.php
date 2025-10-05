<?php

use Illuminate\Support\Facades\Broadcast;
use Modules\Auth\Enums\UserTypeEnum;

// Online Land Admins
Broadcast::channel('online-land-users', function ($user) {
    if (!in_array($user->type, [UserTypeEnum::ADMIN_EMPLOYEE, UserTypeEnum::ADMIN])) {
        return false;
    }
    return ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'image' => $user->getFirstMediaUrl('avatar')];
});
 // Online School Admins
Broadcast::channel('online-school-users', function ($user) {
    if (!in_array($user->type, [UserTypeEnum::ADMIN_EMPLOYEE, UserTypeEnum::ADMIN])) {
        return false;
    }
    return ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'image' => $user->getFirstMediaUrl('avatar')];
});
// Online School Supervisors
Broadcast::channel('online-school-supervisors', function ($user) {
    if ($user->type != UserTypeEnum::SUPERVISOR) {
        return false;
    }
    return ['id' => $user->id, 'name' => $user->name, 'email' => $user->email, 'image' => $user->getFirstMediaUrl('avatar')];
});
