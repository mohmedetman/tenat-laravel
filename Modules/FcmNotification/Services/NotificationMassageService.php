<?php

namespace Modules\FcmNotification\Services;

use App\Helpers\MediaHelper;
use Modules\Advertisement\Enums\AdvertisementEnum;
use Modules\FcmNotification\Entities\NotificationMassage;
use Modules\FcmNotification\Enums\NotificationTypeEnum;

class NotificationMassageService
{
    public function show()
    {
        return NotificationMassage::query()
            ->firstOrFail();
    }
    public function update(array $data)
    {
        $notificationMassage = NotificationMassage::firstOrFail();
        $notificationMassage->update($data);

    }
}
