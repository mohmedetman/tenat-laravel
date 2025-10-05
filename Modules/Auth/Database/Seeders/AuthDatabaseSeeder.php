<?php

namespace Modules\Auth\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Auth\Enums\AuthEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\ModelParent\Models\ModelParent;
use Modules\School\Models\School;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

class AuthDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenant = TenantModel::current();
        if ($tenant) {
            $this->seedTenantDatabase($tenant);
        } else {
            $this->seedMainDatabase();
        }
    }
    private function seedMainDatabase(): void
    {
        $userTypes = UserTypeEnum::availableTypes();
        $emailTypes = UserTypeEnum::availableTypes();
        $phoneCounter = 0;

        foreach ($userTypes as $type) {
            $alphaType = UserTypeEnum::alphaTypes()[$type];
            $handleKey = in_array($type, $emailTypes) ? 'email' : 'phone';
            $handleValue = in_array($type, $emailTypes) ? "$alphaType@admin.com" : "+20112345678$phoneCounter";

            $user = User::create([
                'name' => $alphaType,
                $handleKey => $handleValue,
                AuthEnum::VERIFIED_AT => now(),
                'status' => true,
                'password' => $alphaType,
                'type' => $type,
                'phone' => "+20112345678$phoneCounter"
            ]);

            if ($handleKey === 'phone') {
                $phoneCounter++;
            }

            if ($type === UserTypeEnum::ADMIN) {
                $user->update([
                    'email' => 'admin@admin.com',
                    'name' => 'Admin',
                    'password' => 'admin123',
                ]);
                $user->assignRole('admin');
            }
            if ($type === UserTypeEnum::PARENT && is_null(TenantModel::current())) {
                ModelParent::factory()->create(['user_id' => $user->id]);
            }
        }
    }
    private function seedTenantDatabase(TenantModel $tenant): void
    {
        $school = $tenant->school;
        TenantHelper::execute($tenant->id, function () use ($school) {
            $user = User::create([
                'email' => $school->email ?? 'admin@admin.com',
                'name' => $school->name ?? 'admin@admin.com',
                'password' => $school->password ?? 'admin123',
                AuthEnum::VERIFIED_AT => now(),
                'status' => true,
                'type' => UserTypeEnum::ADMIN,
                'phone' => $school->admin_phone ?? null
            ]);
            $user->assignRole('admin');
            $school->password = $user->password;
            $school->save();

        });
        $tenant->makeCurrent();
    }
}
