<?php

namespace Modules\ModelParent\Services;

use App\Helpers\MediaHelper;
use App\Models\User;
use Illuminate\Support\Arr;
use Modules\Auth\Enums\AuthEnum;
use Modules\Auth\Enums\UserStatusEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\ModelParent\Models\ModelParent;
use Modules\Student\Models\Student;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

class SchoolModelParentService
{
    private $school_id;
    private $tenant;
    public function __construct()
    {
        $this->tenant = TenantModel::current();
        $this->school_id = $this->tenant->school->id;
    }
    public function index()
    {
        return TenantHelper::executeForLandlord(function () {
            return User::query()
                ->latest()
                ->searchable(['name', 'email', 'phone'])
                ->statusable()
                ->isParent()
                ->withWhereHas('parentSchool', function ($q) {
                    $q->where('school_id', $this->school_id);
                })
                ->withParentDetails()
                ->withWhereHas('modelParent', function ($q) {
                    $q->select(['id', 'user_id', 'is_external'])->externalable();
                })
                ->paginatedCollection();
        });
    }
    public function show($id)
    {
        return TenantHelper::executeForLandlord(function () use ($id) {
            return User::query()
                ->isParent()
                ->withWhereHas('parentSchool', function ($q) {
                    $q->where('school_id', $this->school_id);
                })
                ->withOneParentDetails()
                ->findOrFail($id);
        });
    }
    public function store(array $data)
    {
        return TenantHelper::executeForLandlord(function () use ($data) {
            $data['type'] = UserTypeEnum::PARENT;
            $user = User::create($data);
            $parent = ModelParent::create([
                'id_number' => $data['id_number'] ?? null,
                'user_id' => $user->id,
            ]);
            if ($data['status'] == UserStatusEnum::ACTIVE) {
                $user->email_verified_at = now();
                $user->phone_verified_at = now();
                $user->save();
            }

            MediaHelper::uploadMedia($user, $data['avatar'], AuthEnum::AVATAR_COLLECTION_NAME);
            MediaHelper::uploadMedia($parent, $data['cardImage'], AuthEnum::AVATAR_IDENTITY_CARD);

            $this->syncParentSchool($user);

            return $user->load([
                'modelParent' => function ($q) {
                    $q->select(['id', 'id_number', 'user_id']);
                },
                'modelParent.' . AuthEnum::AVATAR_IDENTITY_CARD,
            ]);
        });
    }
    public function update(array $data, $id)
    {
        return TenantHelper::executeForLandlord(function () use ($data, $id) {
            $user = User::findOrFail($id);
            $user->update($data);
            $parent = $user->modelParent;
            if ($parent) {
                $parent->update(Arr::only($data, [
                    'id_number',
                ]));
            }

            if (isset($data['status']) && $data['status'] == UserStatusEnum::ACTIVE) {
                if ($user->email_verified_at == null) {
                    $user->email_verified_at = now();
                    $user->save();
                }
                if ($user->phone_verified_at == null) {
                    $user->phone_verified_at = now();
                    $user->save();
                }
            }
            if (isset($data['avatar'])) {
                MediaHelper::uploadMedia($user, $data['avatar'], AuthEnum::AVATAR_COLLECTION_NAME);
            }
            if (isset($data['cardImage'])) {
                MediaHelper::uploadMedia($parent, $data['cardImage'], AuthEnum::AVATAR_IDENTITY_CARD);
            }
            return $user->load([
                'modelParent' => function ($q) {
                    $q->select(['id', 'id_number', 'user_id']);
                },
                'modelParent.' . AuthEnum::AVATAR_IDENTITY_CARD,
            ]);
        });
    }

    public function getParentsBySchool($id)
    {
        $parents = User::query()
            ->where('type', UserTypeEnum::PARENT)
            ->withWhereHas('modelParent', function ($q) use ($id) {
                $q->select(['id', 'user_id', 'id_number']);
            })
            ->withWhereHas('students', function ($q) use ($id) {
                $q->whereHas('school', function ($q) use ($id) {
                    $q->where('id', $id);
                });
            })
            ->withParentDetails()
            ->paginatedCollection();
        return $parents;
    }
    private function syncParentSchool($user)
    {
        $user->parentSchool()->syncWithoutDetaching([$this->school_id]);
    }
}
