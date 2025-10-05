<?php

namespace Modules\School\Services;

use App\Enums\StatusEnum;
use App\Helpers\ResourceHelper;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\Map\Helpers\PointHelper;
use Modules\School\Enums\SchoolEnum;
use Modules\School\Models\School;
use Modules\Tenant\Helpers\TenantHelper;

class SchoolService
{

    public function register(array $data)
    {
        $data['location_title'] = $data['location']['title'];
        $data['location'] = PointHelper::destructPoint($data['location']);
        $data['status'] = StatusEnum::PENDING; // Default status when registering a school
        $data['is_external'] = true;
        $school = School::create($data);
        $this->notify($school);
    }
    private function notify($school)
    {
        $school->load(SchoolEnum::IMAGE);
        $imageUrl = ResourceHelper::getFirstMediaOriginalUrl($school, SchoolEnum::IMAGE, defaultImageName:'school-image.jpg');
        TenantHelper::executeForLandlord( function () use (&$school , &$imageUrl) {
            $users = User::whereIn('type',[UserTypeEnum::ADMIN , UserTypeEnum::ADMIN_EMPLOYEE ])->get();
            Notification::send(
                $users,
                new TenantAwareFcmNotification(
                    'school_added_title',
                    'school_added_body',
                    image: $imageUrl,
                    additionalData: [
                        'id' => strval($school->id),
                        'type' => NotificationTypeEnum::SCHOOL_ADDED,
                    ],
                    shouldTranslate: [
                        'title' => true,
                        'body' => true,
                    ],
                    translatedAttributes: [
                        'name' => $school->name,
                    ]
                )
            );
        });
    }
}
