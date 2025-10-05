<?php

namespace Modules\ContactUs\Services;

use App\Models\User;
use Cassandra\Type\UserType;
use Illuminate\Support\Facades\Notification;
use JetBrains\PhpStorm\NoReturn;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\ContactUs\Models\ContactUs;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\FcmNotification;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\School\Models\School;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

readonly class ContactUsService
{

    public function store(array $data)
    {
        $contact = null;

        if (isset($data['school_id'])) {
            $school = School::find($data['school_id']);
            TenantHelper::execute($school->tenant_id, function () use (&$data, &$contact) {
                $contact = ContactUs::create($data);
            });
            $this->notifyContactUsSchool($school->tenant_id, $contact);
        } else {
            $contact = ContactUs::create($data);
            $this->notifyContactUs($contact);
        }

    }

    private function notifyContactUsSchool($tenantId, $contact): void
    {
        TenantHelper::execute($tenantId, function () use ($contact) {
            $users = User::whereIn('type', [UserTypeEnum::ADMIN, UserTypeEnum::ADMIN_EMPLOYEE])->get();

            Notification::send(
                $users,
                new FcmNotification(
                    'contact_us_title',
                    'contact_us_body',
                    additionalData: [
                        'id' => strval($contact->id),
                        'type' => NotificationTypeEnum::CONTACT_US_CREATED,
                    ],
                    shouldTranslate: [
                        'title' => true,
                        'body' => true
                    ]

                )
            );
        });
    }

    private function notifyContactUs($contact): void
    {
        TenantHelper::executeForLandlord(function () use (&$contact) {
            $users = User::whereIn('type', [UserTypeEnum::ADMIN, UserTypeEnum::ADMIN_EMPLOYEE])->get();
            Notification::send(
                $users,
                new TenantAwareFcmNotification(
                    'contact_us_title',
                    'contact_us_body',
                    additionalData: [
                        'id' => strval($contact->id),
                        'type' => NotificationTypeEnum::CONTACT_US_CREATED,
                    ],
                    shouldTranslate: [
                        'title' => true,
                        'body' => true
                    ]
                )
            );
        });
    }

}
