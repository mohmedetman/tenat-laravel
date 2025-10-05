<?php

namespace Modules\Calls\Services;

use App\Helpers\ResourceHelper;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Modules\Calls\Enums\CallStatusEnums;
use Modules\Calls\Helpers\CallHelper;
use Modules\Calls\Models\Call;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\Student\Enums\StudentEnum;
use Modules\Student\Models\Student;
use Modules\Subscription\Helpers\SubscribeHelper;
use Modules\Tenant\Helpers\TenantHelper;

class CallService
{
    public function store($data)
    {
        CallHelper::store($data);
    }

    public function changeStatus($data, $id)
    {
        $call = Call::findOrFail($id);
        $call->status = $data['status'];
        if ($data['status'] == CallStatusEnums::ACCEPTED) {
         $this->notifyParent($call);
        }
        $call->save();
    }

    public function finishedCalls()
    {
        return Call::query()
            ->whereCall(CallStatusEnums::FINISHED)
            ->paginatedCollection();
    }

    public function acceptedCalls()
    {
        return Call::query()
            ->whereCall(CallStatusEnums::ACCEPTED)
            ->paginatedCollection();
    }

    public function makeCall(array $data)
    {
        $user = Auth::user();

        CallHelper::checkStudentStatus($data['student_id'], $data['school_id']);
        // Check Subscription End Date From Landlord
        SubscribeHelper::checkSubscriptionStatus([
            'user_id' => $user->id,
            'school_id' => $data['school_id'],
            'student_id' => $data['student_id']
        ]);

        $call = CallHelper::store([
            'parent_id' => $user->id,
            'student_id' => $data['student_id'],
            'school_id' => $data['school_id']
        ]);
        // TODO: Make event to Embedded and supervisor Real-Time Call
        // event(new NewCallAssigned($supervisor, $call));
    }
    public function notifyParent($call): void
    {
        $student = Student::find($call->student_id);
        $parent_id = $student->user_id;
        $imageUrl = ResourceHelper::getFirstMediaOriginalUrl($student, StudentEnum::AVATAR)
        ?? asset('images/notification.png');
        $notification = new TenantAwareFcmNotification(
            'child_pickup_title',
            'child_pickup_body',
            image: $imageUrl,
            additionalData: [
                'id' => strval($student->id),
                'type' => NotificationTypeEnum::CHILD_PICKUP,
            ],
            shouldTranslate: [
                'title' => true,
                'body' => true,
            ],
            translatedAttributes: [
                'name' => $student->name,
            ]
        );
        TenantHelper::executeForLandlord(function () use ($parent_id ,&$notification) {
            $parent = User::where('id', $parent_id)->first();
            $parent->notify($notification);
        });

    }
}
