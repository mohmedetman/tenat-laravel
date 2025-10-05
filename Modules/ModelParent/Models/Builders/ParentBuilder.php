<?php

namespace Modules\ModelParent\Models\Builders;

use Illuminate\Database\Eloquent\Builder;
use Modules\Auth\Enums\AuthEnum;
use Modules\Student\Enums\StudentEnum;

class ParentBuilder extends Builder
{
    public function withDetails()
    {
        return  $this->select([
            'id',
            'user_id',
        ])->with(['user' => function ($query) {
            $query->select([
                'id',
                'name',
                'email',
                'phone',
                'status'
            ])->with(AuthEnum::AVATAR_RELATIONSHIP_NAME);
        }]);
    }
    public function showDetails()
    {
        return  $this->select([
            'id',
            'id_number',
            'user_id'
        ])->with([
            AuthEnum::AVATAR_IDENTITY_CARD,
            'user' => function ($query) {
                $query->select([
                    'id',
                    'name',
                    'email',
                    'phone',
                    'gender',
                    'status'
                ])->with(AuthEnum::AVATAR_RELATIONSHIP_NAME);
            },
            'students' => function ($query) {
                $query->select([
                    'id',
                    'model_parent_id',
                    'name',
                    'birth_date',
                    'gender',
                    'age_stage',
                    'address',
                ])->with(StudentEnum::AVATAR);
            }
        ]);
    }
}
