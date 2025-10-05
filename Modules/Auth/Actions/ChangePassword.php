<?php

namespace Modules\Auth\Actions;

use App\Models\User;
use Cassandra\Type\UserType;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\FcmNotification;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\Tenant\Models\TenantModel;

class ChangePassword
{
    public function handle(array $data, $user): bool
    {
        $user = User::where('id', $user)->first();
        $user->update([
            'password' => $data['new_password'],
        ]);
        if ($user->type == UserTypeEnum::PARENT){
            $this->notifyUser($user);
        }
        return true;
    }

    private function notifyUser(User $user): void
    {
        $user->notify(new TenantAwareFcmNotification(
            'password_change_title',
            'password_change_body',
            additionalData: [
                'id' => strval($user->id),
                'type' => NotificationTypeEnum::PASSWORD_CHANGED,
            ],
            shouldTranslate: [
                'title' => true,
                'body' => true,
            ],

        ));
    }
    private function notify(): void {

    }

}
