<?php

namespace Modules\FcmNotification\Helpers;

use App\Helpers\TranslationHelper;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\FcmNotification\Entities\NotificationModel;

class NotificationHelper
{
    public static function translatedKey(
        string $key,
        string $value,
        $notifiable,
        ?string $translatedKeyName = null,
        ?array $shouldTranslate = null,
        ?array $translatedAttributes = null,
    ): string {
        $translatedKeyName = $translatedKeyName ?: $value;
        return isset($shouldTranslate[$key]) && $shouldTranslate[$key]
            ?
            __(
                "messages.$translatedKeyName",
                $translatedAttributes ?? [],
                $notifiable->locale ?: ''
            )
            : $value;
    }

    public static function deleteAllTargetNotifications(Model $model): void
    {
        NotificationModel::where('target_id', $model->getKey())
            ->where('target_type', get_class($model))
            ->delete();
    }

    public static function deleteAllModelNotifications(Model $user): void
    {
        NotificationModel::where('notifiable_id', $user->getKey())
            ->where('notifiable_type', get_class($user))
            ->delete();
    }


    public static function getAdmin()
    {
        return User::query()->where('type', UserTypeEnum::ADMIN)->first();
    }
}
