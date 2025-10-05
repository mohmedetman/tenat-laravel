<?php

namespace Modules\Subscription\Helpers;

use App\Enums\StatusEnum;
use App\Models\User;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\FcmNotification;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\Student\Models\Student;
use Modules\Subscription\Models\Subscription;
use Carbon\Carbon;
use Modules\ModelParent\Models\ParentStudent;
use Modules\Student\Exceptions\StudentException;
use Modules\Student\Models\StudentSubscription;
use Modules\Subscription\Enums\SubscriptionEnum;
use Modules\Subscription\Exceptions\SubscriptionException;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

class SubscribeHelper
{
    private static $date;

    public function __construct()
    {
        self::$date = now()->format('Y-m-d');
    }

    public static function createStudentSubscription($data)
    {
        $duration = self::getDuration($data['package_id']);
        $student = Student::findOrFail($data['student_id']);
        // Sync Subscription to Tenant DB
        StudentSubscription::updateOrCreate([
            'student_id' => $data['student_id'],
            'package_subscription_id' => $data['package_id'],
            'start_date' => $duration['start_date']->format('Y-m-d'),
            'end_date' => $duration['end_date']->format('Y-m-d'),
            'status' => true
        ]);
        $tenant = TenantModel::current();
        $student->status = StatusEnum::ACTIVE;
        $student->save();
        TenantHelper::executeForLandlord(function () use ($data, $duration, $student, $tenant) {
            ParentStudent::updateOrCreate([
                'student_id' => $data['student_id'],
                'school_id' => $student->school_id,
                'user_id' => $student->user_id,
                'tenant_id' => $tenant->id,
                'start_date' => null,
            ],
                [
                    'package_subscription_id' => $data['package_id'],
                    'start_date' => $duration['start_date']->format('Y-m-d'),
                    'end_date' => $duration['end_date']->format('Y-m-d'),
                    'status' => true,
                    'student_id' => $data['student_id'],
                    'user_id' => $student->user_id,
                    'tenant_id' => $tenant->id,
                    'school_id' => $tenant->school->id
                ]);
            self::notifyParent($student);
        });

    }

    public static function updateStudentSubscription($student_id, $package_id)
    {

        $has_active_subscription = self::getStudentSubscription($student_id);
        if ($has_active_subscription) {

            $has_renew_subscription = self::getRenewSubscription($student_id, $has_active_subscription);

            if ($has_renew_subscription) {
                return StudentException::hasRenewSubscription();
            }
            self::createRenewSubscription($student_id, $has_active_subscription);
        } else {
            self::createStudentSubscription($student_id, $package_id);
        }
    }


    public static function getDuration($package_id)
    {
        return self::getDurationFrom($package_id, self::$date);
    }

    public static function getStudentSubscription($student_id)
    {
        $student = Student::findOrFail($student_id);
        return $student->subscriptions()
            ->wherePivot('status', true)
            ->wherePivot('end_date', '>', self::$date)
            ->first();
    }

    public static function getRenewSubscription($student_id, $has_active_subscription)
    {
        $student = Student::findOrFail($student_id);

        $current_end = Carbon::parse($has_active_subscription->pivot->end_date);
        return $student->subscriptions()
            ->where('student_subscriptions.status', true)
            ->where('student_subscriptions.start_date', '>', $current_end)
            ->first();
    }

    public static function createRenewSubscription($student_id, $has_active_subscription)
    {
        $start = Carbon::parse($has_active_subscription->pivot->end_date)->addMinute();
        $duration = self::getDurationFrom($has_active_subscription->id, $start);

        $student = Student::findOrFail($student_id);

        $student->subscriptions()->attach($has_active_subscription->id, [
            'start_date' => $duration['start_date'],
            'end_date' => $duration['end_date'],
            'status' => true,
        ]);
    }

    public static function getDurationFrom($package_id, $start_from)
    {
        $subscription = Subscription::findOrFail($package_id);

        $start_date = Carbon::parse($start_from ?? now());

        switch ($subscription->package_duration) {
            case SubscriptionEnum::MONTH:
                $end_date = $start_date->copy()->addMonth();
                break;
            case SubscriptionEnum::THREE_MONTHS:
                $end_date = $start_date->copy()->addMonths(3);
                break;
            case SubscriptionEnum::SIX_MONTHS:
                $end_date = $start_date->copy()->addMonths(6);
                break;
            case SubscriptionEnum::NINE_MONTHS:
                $end_date = $start_date->copy()->addMonths(9);
                break;
            case SubscriptionEnum::YEAR:
                $end_date = $start_date->copy()->addYear();
                break;
            default:
                return StudentException::invalidPackageDuration();
        }

        return [
            'start_date' => $start_date,
            'end_date' => $end_date,
        ];
    }

    public static function checkSubscriptionStatus($data) // Check Invalid Subscription
    {
        $result = TenantHelper::executeForLandlord(function () use ($data) {
            return ParentStudent::where('user_id', $data['user_id'])
                ->where('school_id', $data['school_id'])
                ->where('student_id', $data['student_id'])
                ->whereDate('end_date', '>', now()->format('Y-m-d'))
                ->exists();
        });

        if (!$result) {
            return SubscriptionException::invalidSubscription();
        }
    }

    public static function checkValidSubscriptionStatus($data) // Check Valid Subscription
    {
        $result = TenantHelper::executeForLandlord(function () use ($data) {
            return ParentStudent::where('user_id', $data['user_id'])
                ->where('school_id', $data['school_id'])
                ->where('student_id', $data['student_id'])
                ->whereDate('end_date', '>', now()->format('Y-m-d'))
                ->exists();
        });

        if ($result) {
            return SubscriptionException::validSubscription();
        }

    }
    private static  function notifyParent($student): void
    {
        TenantHelper::executeForLandlord(function () use ($student) {
            $parent = User::where('id', $student->user_id)->first();
            if ($parent) {
                $notification = new TenantAwareFcmNotification(
                    'child_added_title',
                    'child_added_body',
                    additionalData: [
                        'id' => strval($student->id),
                        'type' => NotificationTypeEnum::CHILD_ADDED,
                    ],
                    shouldTranslate: [
                        'title' => true,
                        'body' => true,
                    ],
                    translatedAttributes: [
                        'name' => $student->name,
                        'age_stage' => $student->age_stage,
                    ]
                );
                $parent->notify($notification);
            }
        });
    }
}
