<?php

namespace Modules\Subscription\Models\Builders;

use App\Models\Builders\UserBuilder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Enums\AuthEnum;
use Modules\Student\Enums\StudentEnum;

class SubscriptionBuilder extends Builder
{
    public function adminDetails()
    {
        return $this->select([
            'id',
            'package_name',
            'package_duration',
            'package_price',
            'status',
        ]);
    }
    public function showDetails()
    {
        return $this->select([
            'id',
            'package_name',
            'package_duration',
            'package_price',
            'status',
        ]);
    }
    public function showAllDetails()
    {
        return $this->select([
            'id',
            'package_name'
        ])->with([
            'students' => function ($q) {
                $q->select([
                    'students.id',
                    'name',
                    'birth_date',
                    'age_stage',
                    'building_number',
                    'floor',
                    'user_id',
                    'address',
                ])->with([
                    StudentEnum::AVATAR,
                    'subscriptions',
                    'oldSubscriptions',
                    'activeSubscription',
                    'parent' => function ($q) {
                        $q->select(['id', 'id_number', 'user_id'])
                            ->with([AuthEnum::AVATAR_IDENTITY_CARD, 'user' => function ($q) {
                                $q->select(['id', 'name', 'email', 'phone', 'gender']);
                            }]);
                    }
                ]);
            }
        ]);
    }
}
