<?php

namespace Modules\FcmNotification\Notifications;

use Illuminate\Contracts\Queue\ShouldQueue;
use NotificationChannels\Fcm\FcmChannel;
use Spatie\Multitenancy\Jobs\NotTenantAware;

class TenantAwareFcmNotification extends BaseFcmNotification implements NotTenantAware
{
}
