<?php

namespace Modules\Employee\Services;

use App\Helpers\MediaHelper;
use App\Models\User;
use Modules\Auth\Enums\AuthEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Auth\Services\UserService;
use Modules\Tenant\Helpers\TenantHelper;

class AdminEmployeeDashboardService
{
    public function index()
    {
        return User::where('type', UserTypeEnum::ADMIN_EMPLOYEE)
            ->latest('id')
            ->searchable(['name', 'email', 'phone'])
            ->showEmployee()
            ->paginatedCollection();
    }
    public function show(int $id)
    {
        return User::where('type', UserTypeEnum::ADMIN_EMPLOYEE)
            ->showEmployeeDetails('roles')
            ->findOrFail($id);
    }
    public function store(array $data)
    {
        TenantHelper::getTenantDBFacade()->transaction(function () use ($data) {
            UserService::columnExists($data['email'], columnName: 'email', errorKey: 'email');
            UserService::columnExists($data['phone'], columnName: 'phone', errorKey: 'phone');
            $employee = User::create(array_merge($data, ['type' => UserTypeEnum::ADMIN_EMPLOYEE]));
            $employee->{AuthEnum::VERIFIED_AT} = now();
            $employee->save();
            $employee->roles()->attach($data['role_id']);
            MediaHelper::uploadMedia($employee, $data['avatar'] ?? null, AuthEnum::AVATAR_COLLECTION_NAME);
        });
    }
    public function update(array $data, $id)
    {
        $employee = User::where('type', UserTypeEnum::ADMIN_EMPLOYEE)->findOrFail($id);
        if (isset($data['email'])) {
            UserService::columnExists($data['email'], columnName: 'email', errorKey: 'email', id: $id);
        }
        $employee->update($data);
        if (isset($data['role_id'])) {
            $employee->roles()->sync($data['role_id']);
        }
        if (isset($data['avatar'])) {
            MediaHelper::uploadMedia($employee, $data['avatar'] ?? null, AuthEnum::AVATAR_COLLECTION_NAME);
        }
    }
    public function delete($ids)
    {
        if (is_array($ids)) {
            User::where('type', UserTypeEnum::ADMIN_EMPLOYEE)
                ->whereIntegerInRaw('id', $ids)
                ->delete();
        } else if ($ids == "all") {
            User::where('type', UserTypeEnum::ADMIN_EMPLOYEE)->delete();
        } else {
            throw new \Exception(translate_word('delete_ids'));
        }
    }
    public function changeStatus(array $data, $id)
    {
        $employee = User::where('type', UserTypeEnum::ADMIN_EMPLOYEE)->findOrFail($id);
        $employee->update($data);
    }
}
