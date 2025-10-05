<?php

namespace Modules\ModelParent\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Auth\Enums\GenderEnum;
use Modules\Auth\Enums\UserStatusEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\ModelParent\Models\ModelParent;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

class ModelParentDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $tenant = TenantModel::current();
        $tenantId = $tenant->id;
        $parents = [];

        TenantHelper::executeForLandlord(function () use (&$parents) {
            $parents = User::where('type', UserTypeEnum::PARENT)->pluck('id')->toArray();
        });
//        for ($i = 0; $i < 10; $i++) {
//            $modelParent []
//        }


    //     // Create 10 model parents with random data
    //     for ($i = 0; $i < 10; $i++) {
    //         $user = User::create([
    //             'name' => fake()->name(),
    //             'email' => fake()->unique()->safeEmail(),
    //             'password' => bcrypt('password'),
    //             'status' => UserStatusEnum::ACTIVE,
    //             'type' => UserTypeEnum::PARENT,
    //             'gender' => GenderEnum::MALE,
    //             'phone' => fake()->phoneNumber(),
    //             'email_verified_at' => now(),
    //             'phone_verified_at' => now(),
    //         ]);
    //         ModelParent::create([
    //             'user_id' => $user->id,
    //             'id_number' => fake()->unique()->numerify('########'),
    //             'is_external' => false, // Assuming this is a required field
    //         ]);
    //     }

    }
}
