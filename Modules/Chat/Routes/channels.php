<?php

use Illuminate\Support\Facades\Broadcast;
use Modules\Auth\Enums\AuthEnum;

Broadcast::channel('chat.{id}', function ($user, $id) {
    return
        $user->id == $id
        && $user->{AuthEnum::VERIFIED_AT}
        && $user->status == true;
});

Broadcast::channel('chat', function ($user) {
    if ($user) {
        return [
            'id' => $user->id,
        ];
    }

    return false;
});
