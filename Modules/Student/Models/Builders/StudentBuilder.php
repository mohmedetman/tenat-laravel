<?php

namespace Modules\Student\Models\Builders;

use App\Models\Builders\UserBuilder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Enums\AuthEnum;
use Modules\Student\Enums\StudentEnum;

class StudentBuilder extends Builder
{
    public function adminDetails()
    {
        return  $this->select([
            'id',
            'name',
            'gender',
            'status',
            'is_external',
        ])->with(['avatar']);
    }

    public function showDetails()
    {
        return $this->select([
            'id',
            'name',
            'gender',
            'status',
            'birth_date',
            'age_stage',
            'building_number',
            'floor',
            'user_id',
            'address',
            'government',
        ])->with([
            'countryGovernment',
            StudentEnum::AVATAR,
            StudentEnum::RECORD,
            'parent' => function (UserBuilder|BelongsTo $q) {
                $q->parentDetails();
            }
        ]);
    }
    public function showOnlyStudentDetails()
    {
        return $this->select([
            'id',
            'name',
            'gender',
            'birth_date',
            'age_stage',
            'building_number',
            'floor',
            'user_id',
            'address',
            'school_id',
            'government',
        ])->with([
            StudentEnum::AVATAR,
            StudentEnum::RECORD,
            'school:id,name',
            'activeSubscription:id,student_id,package_subscription_id',
            'activeSubscription.package:id,package_name',
            'countryGovernment'
        ]);
    }
    public function showDetailsBySubscription()
    {
        return $this->select([
            'id',
            'name',
            'user_id',
        ])->with([
            StudentEnum::AVATAR,
            // 'activeSubscription',
            'subscriptions:id,package_name',
            'parent' => function ($q) {
                $q->select(['id', 'name'])->with(AuthEnum::AVATAR_RELATIONSHIP_NAME);
            }
        ]);
    }
    public function showDetailsByParent()
    {
        return $this->select([
            'id',
            'name',
            'gender',
            'age_stage',
            'address',
            'birth_date',
            'building_number',
            'floor',
            'school_id',
        ])->with([
            StudentEnum::AVATAR,
            StudentEnum::RECORD,
            'school:id,name',
            'subscriptions:id,student_id,start_date,end_date,package_subscription_id',
            'subscriptions.package:id,package_name',
        ]);
    }
    public function withSubscribe()
    {
        return $this->with('activeSubscription', function ($q) {
            return $q->select(['id', 'student_id', 'package_subscription_id', 'start_date', 'end_date'])
                ->with('package:id,package_name,package_duration')
                ->first();
        });
    }
    public function callStudent($type): StudentBuilder
    {
        return $this->select([
            'id',
            'name',
            'age_stage',
            'birth_date',
        ])->withWhereHas('calls', function ($q) use ($type) {
            $q->where('status', $type)->where('supervisor_id', auth()->user()->id);
        })->with(['avatar', 'calls' => function ($q) {
            $q->select(['id', 'student_id']);
        }]);
    }
}
