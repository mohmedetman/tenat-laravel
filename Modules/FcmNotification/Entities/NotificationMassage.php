<?php

namespace Modules\FcmNotification\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Tenant\Traits\TenantSwitcher;

class NotificationMassage extends Model
{
    use TenantSwitcher;
    protected $fillable = [
        'massage',
    ];
}
