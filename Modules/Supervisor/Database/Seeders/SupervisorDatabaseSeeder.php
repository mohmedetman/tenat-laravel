<?php

namespace Modules\Supervisor\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Auth\Enums\AuthEnum;
use Modules\Auth\Enums\GenderEnum;
use Modules\Auth\Enums\UserTypeEnum;

class SupervisorDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gender = GenderEnum::getValues();

        for ($i = 0; $i < 5; $i++) {
            $user = User::create([
                'name' => fake()->name(),
                'email' => 'supervisor' . ($i + 1) . '@example.com',
                'password' => bcrypt('password'),
                'type' => UserTypeEnum::SUPERVISOR,
                'phone' => '123456789' . $i,
                'status' => true,
                'gender' => $gender[array_rand($gender)],
                AuthEnum::VERIFIED_AT => now(),
            ]);
        }
    }
}
