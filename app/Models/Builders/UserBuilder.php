<?php

namespace App\Models\Builders;

use Illuminate\Database\Eloquent\Builder;
use Modules\Auth\Enums\AuthEnum;
use Modules\Auth\Enums\LoginTypeEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Auth\Helpers\UserTypeHelper;
use Modules\Auth\Traits\VerificationBuilderTrait;
use Modules\Chat\Traits\ChatTrait;

// use Modules\Chat\Traits\ChatTrait;

class UserBuilder extends Builder
{
    use VerificationBuilderTrait, ChatTrait;

    public function loginByType(array $data, $type): UserBuilder
    {
        return $this->when(is_numeric($data['handle']), fn(self $q) => $q->where('phone', $data['handle']))
            ->when(!is_numeric($data['handle']), fn(self $q) => $q->where('email', $data['handle']))
            ->when($type == LoginTypeEnum::DASHBOARD, function (self $q) {
                $q->whereIn('type', UserTypeHelper::nonMobileTypes());
            })
            ->when($type == LoginTypeEnum::MOBILE, function (self $q) {
                $q->whereIn('type', UserTypeHelper::mobileTypes());
            });
    }

    public function withMinimalSelectedColumns(array $excludeColumns = [], array $additionalColumns = []): UserBuilder
    {
        $columns = array_diff([
            'users.id',
            'users.name',
            'users.phone',
            'users.email',
            'users.status',
        ], array_map(fn($column) => "users.$column", $excludeColumns));

        return $this->select([...$columns, ...$additionalColumns]);
    }

    public function withConditionalAvatar(bool $withAvatar = true)
    {
        return $this->when($withAvatar, fn(self $q) => $q->with('avatar'));
    }

    public function withMinimalDetails(bool $withAvatar = true, array $excludeColumns = [], array $additionalColumns = [])
    {
        return $this
            ->withMinimalSelectedColumns($excludeColumns, $additionalColumns)
            ->withConditionalAvatar($withAvatar);
    }

    public function whereIsAdmin(): UserBuilder
    {
        return $this->where('type', UserTypeEnum::ADMIN);
    }

    public function whereActive(): UserBuilder
    {
        return $this->where('status', true);
    }
    public function withUserDetails()
    {
        return $this->select([
            'id',
            'name',
            'phone',
            'email',
            'address',
        ])->with('avatar');
    }
    public function showEmployee(...$relations)
    {
        return $this->select([
            'id',
            'name',
            'phone',
            'email',
            'status'
        ])->with(['avatar', ...$relations]);
    }
    public function showSupervisor()
    {
        return $this->select([
            'id',
            'name',
            'phone',
            'email',
            'status'
        ])->with(['avatar']);
    }
    public function showEmployeeDetails(...$relations)
    {
        return $this->select([
            'id',
            'name',
            'phone',
            'email',
            'status',
            'gender'
        ])->with(['avatar', ...$relations]);
    }
    public function showSupervisorDetails()
    {
        return $this->select([
            'id',
            'name',
            'phone',
            'email',
            'status',
            'gender'
        ])->with([AuthEnum::AVATAR_RELATIONSHIP_NAME]);
    }
    public function withUserTestimonial()
    {
        return $this->select([
            'id',
            'name',
            // 'type'
        ])->with('avatar');
    }
    public function clientsOnly()
    {
        return $this
            ->whereIn('type', UserTypeEnum::getAvailable())
            ->whereActive();
    }

    public function withParentDetails()
    {
        return $this->select([
            'id',
            'name',
            'phone',
            'email',
            'status',
            'gender',
        ])->with('avatar');
    }
    public function withOneParentDetails()
    {
        return $this->select([
            'id',
            'name',
            'phone',
            'email',
            'status',
            'gender'
        ])->with([AuthEnum::AVATAR_RELATIONSHIP_NAME, 'modelParent:id,user_id,id_number', 'modelParent.' . AuthEnum::AVATAR_IDENTITY_CARD]);
    }
    public function parentDetails()
    {
        return $this->select([
            'id',
            'name',
            'phone',
            'email',
            'gender'
        ])->with([
            AuthEnum::AVATAR_RELATIONSHIP_NAME,
            'modelParent:id,user_id,id_number',
            'modelParent.' . AuthEnum::AVATAR_IDENTITY_CARD
        ]);
    }
    public function showParentDetails()
    {
        return $this->select([
            'id',
            'name',
            'phone',
            'email',
            'status'
        ])->with(['avatar', 'modelParent:id']);
    }
    public function isParent()
    {
        return $this->where('type', UserTypeEnum::PARENT);
    }
    public function isSupervisor(): UserBuilder
    {
        return $this->where('type', UserTypeEnum::SUPERVISOR);
    }

    // public function parentDetails()
    // {
    //     return $this->select([
    //         'id',
    //         'id_number',
    //         'user_id'
    //     ])->with([
    //         'user:id,name,phone,email,gender',
    //         'user.avatar'
    //     ]);
    // }
    // public function userDetails()
    // {
    //     return $this->select([
    //         'id',
    //         'name',
    //         'gender',
    //         'phone',
    //         'email',
    //     ]);
    // }

}
