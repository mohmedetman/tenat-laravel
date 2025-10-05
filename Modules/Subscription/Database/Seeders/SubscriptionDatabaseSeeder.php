<?php

namespace Modules\Subscription\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Auth\Enums\UserStatusEnum;
use Modules\Subscription\Enums\SubscriptionEnum;
use Modules\Subscription\Models\Subscription;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;
use Faker\Factory as Faker;

class SubscriptionDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenant = TenantModel::current();
        $tenantId = $tenant->id;
        $faker = Faker::create();
        $durations = SubscriptionEnum::getDurations();
        $status = UserStatusEnum::getStatus();
        $subscriptions = [];
        for ($i = 0; $i < 10; $i++) {
            $subscriptions[] = [
                'package_duration' => $durations[array_rand($durations)],
                'package_name' => $faker->name(),
                'package_price' => rand(100, 1000),
                'status' => $status[array_rand($status)],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        TenantHelper::execute($tenantId, function () use (&$subscriptions) {
            Subscription::insert($subscriptions);
        });
        $tenant->makeCurrent();
    }
}
