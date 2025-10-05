<?php

namespace Modules\FcmNotification\Entities;

use App\Models\User;
use App\Traits\PaginationTrait;
use App\Traits\Searchable;
use Illuminate\Notifications\DatabaseNotification;
use Modules\Tenant\Traits\TenantSwitcher;

class NotificationModel extends DatabaseNotification
{
    use PaginationTrait ,TenantSwitcher ,Searchable;
    public function scopeWhereUserNotifiableType($query)
    {
        return $query->whereNotifiableType(User::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class , 'notifiable_id');
    }
}
