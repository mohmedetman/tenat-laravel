<?php

namespace Modules\Subscription\Services;

use Carbon\Carbon;
use Modules\Auth\Enums\AuthEnum;
use Modules\Student\Enums\StudentEnum;
use Modules\Student\Models\StudentSubscription;
use Modules\Subscription\Helpers\SubscribeHelper;

class SubscriptionService
{
    public function index()
    {
        return StudentSubscription::query()
            ->latest('id')
            ->select(['id', 'student_id', 'package_subscription_id', 'end_date', 'status'])
            ->with([
                'student:id,name,user_id',
                'student.' . StudentEnum::AVATAR,
                'package:id,package_name',
                'student.parent:id,name',
                'student.parent.' . AuthEnum::AVATAR_RELATIONSHIP_NAME,
            ])
            ->where(function ($q) {
                $q->searchByRelation(relationName: 'student')
                    ->searchByRelation(relationName: 'package', columns: ['package_name'], orWhere: true);
            })
            ->statusable()
            ->when(request()->has('date') && is_array(request('date')), function ($q) {
                $from = Carbon::parse(request('date')['from'] ?? now())->startOfDay();
                $to = Carbon::parse(request('date')['to'] ?? now())->startOfDay();
                $q->whereBetween('end_date', [$from, $to]);
            })
            ->paginatedCollection();
    }

    public function show($id)
    {
        return StudentSubscription::query()
            ->select(['id', 'student_id', 'package_subscription_id', 'end_date', 'status'])
            ->with([
                'student:id,name,user_id,birth_date,age_stage,address,building_number,floor,school_id',
                'student.' . StudentEnum::AVATAR,
                'student.' . StudentEnum::RECORD,
                'student.school:id,name',
                'package:id,package_name',
                'student.parent:id,name,phone,email,gender',
                'student.parent.modelParent:id,user_id,id_number',
                'student.parent.modelParent.' . AuthEnum::AVATAR_IDENTITY_CARD,
                'student.parent.' . AuthEnum::AVATAR_RELATIONSHIP_NAME
            ])
            ->findOrFail($id);
    }

    public function showOldSubscriptions($studentId)
    {
        return StudentSubscription::query()
            ->select(['id', 'student_id', 'package_subscription_id', 'start_date', 'end_date'])
            ->with([
                'package:id,package_name',
            ])
            ->where('student_id', $studentId)
            ->where('end_date', '<', now()->format('Y-m-d'))
            ->paginatedCollection();
    }
    public function assign(array $data)
    {
        SubscribeHelper::createStudentSubscription($data);
    }
}
