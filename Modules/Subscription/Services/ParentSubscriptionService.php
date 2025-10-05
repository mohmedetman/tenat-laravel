<?php

namespace Modules\Subscription\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Enums\AuthEnum;
use Modules\Student\Enums\StudentEnum;
use Modules\Student\Models\StudentSubscription;
use Modules\Tenant\Helpers\TenantHelper;

class ParentSubscriptionService
{
    public function index()
    {
        $user_id = Auth::id();
        // Get Parent Tenants
        $tenant_ids = DB::table('parent_student')
            ->where('user_id', $user_id)
            ->distinct()
            ->pluck('tenant_id')
            ->toArray();
        $subscriptions = [];
        foreach ($tenant_ids as $tenant_id) {
            $subscriptions = TenantHelper::executeForTnant($tenant_id, function () use ($user_id) {
                return StudentSubscription::query()
                    ->select(['id', 'student_id', 'package_subscription_id', 'start_date', 'end_date', 'status'])
                    ->with([
                        'student' => function ($q) use ($user_id) {
                            $q->where('user_id', $user_id)
                                ->select([
                                    'id',
                                    'name',
                                    'user_id',
                                    'school_id',
                                    'age_stage',
                                    'birth_date',
                                    'address',
                                    'building_number',
                                    'floor'
                                ])
                                ->with(['school:id,name', StudentEnum::AVATAR]);
                        },
                        'package:id,package_name',
                    ])
                    ->get();
            });
        }
        return $subscriptions;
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
}
