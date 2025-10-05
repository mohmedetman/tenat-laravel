<?php

namespace Modules\FcmNotification\Traits;

use Modules\FcmNotification\Helpers\NotificationHelper;

trait DeleteNotificationOnDelete
{
    public static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            NotificationHelper::deleteAllTargetNotifications($model);
            NotificationHelper::deleteAllModelNotifications($model);
        });
    }
}
