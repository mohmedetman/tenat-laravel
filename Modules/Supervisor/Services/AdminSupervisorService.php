<?php

namespace Modules\Supervisor\Services;

use App\Enums\StatusEnum;
use App\Helpers\MediaHelper;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Enums\AuthEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Auth\Services\UserService;

class AdminSupervisorService
{
    private $userType;
    public function __construct()
    {
        $this->userType = UserTypeEnum::SUPERVISOR;
    }
    public function index()
    {
        return User::where('type', $this->userType)
            ->latest('id')
            ->showSupervisor()
            ->searchable(['name', 'email', 'phone'])
            ->paginatedCollection();
    }
    public function show($id)
    {
        return User::where('type', $this->userType)
            ->showSupervisorDetails()
            ->findOrFail($id);
    }
    public function store(array $data)
    {
        return DB::transaction(function () use ($data) {
            UserService::columnExists($data['phone'], type:$this->userType);
            UserService::columnExists($data['email'], columnName: 'email', errorKey: 'email', type:$this->userType);
            $data['email_verified_at'] = now();
            $data['phone_verified_at'] = now();
            $data['status'] = StatusEnum::ACTIVE;
            $supervisor = User::create(array_merge($data, ['type' => $this->userType]));
            MediaHelper::uploadMedia($supervisor, $data['avatar'] ?? null, AuthEnum::AVATAR_COLLECTION_NAME);
            return $supervisor->load(AuthEnum::AVATAR_RELATIONSHIP_NAME);
        });
    }
    public function update(array $data, $id)
    {
        $supervisor = User::where('type', $this->userType)->findOrFail($id);
        if (isset($data['email'])) {
            UserService::columnExists($data['email'], columnName: 'email', errorKey: 'email', id: $id, type:$this->userType);
        }
        if (isset($data['phone'])) {
            UserService::columnExists($data['phone'], columnName: 'phone', errorKey: 'phone', id: $id, type:$this->userType);
        }
        $supervisor->update($data);
        if (isset($data['avatar'])) {
            MediaHelper::uploadMedia($supervisor, $data['avatar'] ?? null, AuthEnum::AVATAR_COLLECTION_NAME);
        }
    }
    public function destroy($ids)
    {
        if (is_array($ids)) {
            User::where('type', $this->userType)
                ->whereIntegerInRaw('id', $ids)
                ->delete();
        } else if ($ids == "all") {
            User::where('type', $this->userType)->delete();
        } else {
            throw new \Exception(translate_word('delete_ids'));
        }
    }
    public function changeStatus($id)
    {
        $supervisor = User::where('type', $this->userType)->findOrFail($id);
        $supervisor->update(['status' => !$supervisor->status]);
    }
}
