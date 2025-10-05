<?php

namespace Modules\Role\Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Modules\AboutUs\Helpers\AboutUsPermissionDefinition;
use Modules\Advertisement\Helpers\AdvertisementPermissionDefinition;
use Modules\ContactUs\Helpers\ContactUsPermissionDefinition;
use Modules\Employee\Helpers\EmployeePermissionHelper;
use Modules\Footer\Helpers\FooterPermissionDefinition;
use Modules\Help\Helpers\HelpPermissionDefinition;
use Modules\ModelParent\Helpers\ModelParentPermissionDefinition;
use Modules\Role\Helpers\PermissionCacheHelper;
use Modules\Role\Helpers\PermissionHelper;
use Modules\Role\Helpers\RolePermissionDefinition;
use Modules\Role\Models\Role;
use Modules\PrivacyPolicy\Helpers\PrivacyPolicyPermissionDefinition;
use Modules\School\Helpers\SchoolPermissionHelper;
use Modules\SmsMessage\Helpers\SmsMessagePermissionHelper;
use Modules\Student\Helpers\StudentPermissionDefinition;
use Modules\Subscription\Helpers\SubscriptionPermissionDefinition;
use Modules\Supervisor\Helpers\SupervisorPermissionHelper;
use Modules\Term\Helpers\TermPermissionDefinition;

class RoleDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguard();

        $this->createRoles();
    }

    public function createPermissions()
    {
        $allPermissions = [
            ...RolePermissionDefinition::permissions(),
            ...TermPermissionDefinition::permissions(),
            ...ContactUsPermissionDefinition::permissions(),
            ...AboutUsPermissionDefinition::permissions(),
            ...AdvertisementPermissionDefinition::permissions(),
            ...ContactUsPermissionDefinition::permissions(),
            ...EmployeePermissionHelper::permissions(),
            ...FooterPermissionDefinition::permissions(),
            ...HelpPermissionDefinition::permissions(),
            ...ModelParentPermissionDefinition::permissions(),
            ...PrivacyPolicyPermissionDefinition::permissions(),
            ...StudentPermissionDefinition::permissions(),
            ...SubscriptionPermissionDefinition::permissions(),
            ...TermPermissionDefinition::permissions(),
            ...SmsMessagePermissionHelper::permissions(),
            ...SchoolPermissionHelper::permissions(),
            ...SupervisorPermissionHelper::permissions(),
        ];

        $latestPermissions = [];

        foreach ($allPermissions as $parentPermission => $operations) {
            $permission = [];
            foreach ($operations as $operation) {
                $permissionName = PermissionHelper::generatePermissionName($operation, $parentPermission);
                $permission['name'] = $permissionName;

                PermissionHelper::permissionModel()::firstOrCreate(['name' => $permission['name']], $permission);
                $latestPermissions[] = $permission;
            }
        }

        PermissionCacheHelper::setCachedPermissions();

        $permissions = collect($latestPermissions)->pluck('name')->toArray();

        return PermissionHelper::permissionModel()::whereIn('name', $permissions)->get();
    }

    private function createRoles()
    {
        $allPermissions = $this->createPermissions();

        $role = Role::query()->firstOrCreate(['name' => 'admin'], ['name' => 'admin']);

        $role->permissions()->sync($allPermissions->pluck('id')->toArray());
    }
}
