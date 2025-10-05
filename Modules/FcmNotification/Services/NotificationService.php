<?php

namespace Modules\FcmNotification\Services;

use Modules\Auth\Traits\UserSetter;
use Modules\FcmNotification\Entities\NotificationModel;

class NotificationService
{
    use UserSetter;

    public function index()
    {
         return NotificationModel::whereUserNotifiableType()
            ->whereNotifiableId($this->getUser()->id)

           ->when(isset(request()->read ) && request()->read == 0 , function ($query) {
               $query->where('read_at', NULL);
           })
            ->when(isset(request()->read ) && request()->read == 1 , function ($query) {
                $query->where('read_at','!=', NULL);
            })
            ->latest()
            ->paginatedCollection();
    }

    public function markOneAsRead(string $notification): bool|int
    {

        $notification = NotificationModel
            ::where('id', $notification)
            ->firstOrFail(['id', 'read_at']);
        return $notification->update(['read_at' => now()]);
    }

    public function markAllAsRead(): bool|int
    {
        return NotificationModel::whereUserNotifiableType()
            ->whereNotifiableId($this->getUser()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function deleteNotification(string $notification)
    {
        $notification = NotificationModel::where('id',$notification)->firstOrFail();
        return $notification->delete();
    }

    public function deleteAllNotifications()
    {
        return NotificationModel::whereUserNotifiableType()
            ->whereNotifiableId($this->getUser()->id)
            ->delete();
    }

    public function indexDashboard()
    {
        return NotificationModel::
        with(['user' => function ($query) {
            return $query->select(['id', 'name', 'email', 'phone'])->with('avatar');
        }])->latest()
            ->paginatedCollection();
    }
}
