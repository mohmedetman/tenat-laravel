<?php

namespace Modules\ModelParent\Services;

use App\Helpers\MediaHelper;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Enums\AuthEnum;
use Modules\Auth\Enums\UserStatusEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\ModelParent\Models\ModelParent;
use Modules\Student\Models\Student;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

class AdminModelParentService
{
    public function index()
    {
        $school_id = TenantModel::current()->school->id;
        return TenantHelper::executeForLandlord(function () use ($school_id) {
            return User::query()
                ->searchable(['name', 'email', 'phone'])
                ->statusable()
                ->isParent()
                ->withWhereHas('schools', function ($q) use ($school_id) {
                    $q->where('school_id', $school_id);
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
                ->withOneParentDetails()
                ->findOrFail($id);
        });
    }
    public function showStudent($id)
    {
        return Student::query()
            ->showOnlyStudentDetails()
            ->findOrFail($id);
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
            $parent = $user->parent;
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

    public function destroy($ids)
    {
        if (is_array($ids)) {
            $parents = ModelParent::whereIntegerInRaw('id', $ids)->get();
            foreach ($parents as $parent) {
                $parent->user()->delete();
                $parent->delete();
            }
        } else if ($ids == 'all') {
            $parents = ModelParent::all();
            foreach ($parents as $parent) {
                $parent->user()->delete();
                $parent->delete();
            }
        } else {
            throw new \Exception(translate_word('delete_ids'));
        }
    }

    public function getParentsBySchool($id)
    {
        $parents = User::query()
            ->where('type', UserTypeEnum::PARENT)
            ->searchable(['name', 'email', 'phone'])
            ->withWhereHas('modelParent', function ($q) {
                $q->select(['id', 'user_id', 'id_number']);
            })
            ->withWhereHas('parentSchool', function ($q) use ($id) {
                $q->where('school_id', $id);
            })
            ->withParentDetails()
            ->paginatedCollection();
        return $parents;
    }
}
