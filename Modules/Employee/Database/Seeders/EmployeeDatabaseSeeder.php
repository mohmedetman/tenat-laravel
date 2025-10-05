<?php

namespace Modules\Employee\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Auth\Enums\AuthEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Role\Helpers\PermissionHelper;
use Modules\Role\Models\Role;

class EmployeeDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'admin_employee'], ['name' => 'admin_employee']);
        for( $i = 0; $i < 10; $i++) {
            $user = User::create([
                'name' => 'Employee ' . ($i + 1),
                'email' => 'employee' . ($i + 1) . '@example.com',
                'password' => bcrypt('password'),
                'type' => UserTypeEnum::ADMIN_EMPLOYEE,
                'phone' => '123456789'. $i,
                'status' => true,
                AuthEnum::VERIFIED_AT => now(),
            ]);
            $user->assignRole($role->name);
            $permissions = PermissionHelper::permissionModel()::take(30)->pluck('id')->toArray();
            $role->permissions()->sync($permissions);
        }
    }
}
