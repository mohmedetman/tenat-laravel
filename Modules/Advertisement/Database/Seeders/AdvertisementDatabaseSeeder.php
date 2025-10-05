<?php

namespace Modules\Advertisement\Database\Seeders;

use App\Enums\StatusEnum;
use Illuminate\Database\Seeder;
use Modules\Advertisement\Enums\AdvertisementEnum;
use Modules\Advertisement\Models\Advertisement;
use Modules\Tenant\Models\TenantModel;

class AdvertisementDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $status = StatusEnum::getStatus();
        $durations = AdvertisementEnum::getDuration();
        $is_landlord = is_null(TenantModel::current()) ? true : false;
        for ($i = 0; $i < 10; $i++) {
            $advertisment = Advertisement::create([
                'title' => fake()->name(),
                'link' => fake()->url(),
                'description' => fake()->text(),
                'status' => $status[array_rand($status)],
                'duration' => $durations[array_rand($durations)],
                'tenant_id' => $is_landlord ? null : TenantModel::current()->id,
                'advertisable_type' => $is_landlord ? AdvertisementEnum::LANDLORD : AdvertisementEnum::SCHOOL,
                'advertisable_id' => $is_landlord ? 1 : TenantModel::current()->school->id
            ]);

            if ($advertisment->status == StatusEnum::ACTIVE) {
                switch ($advertisment->duration) {
                    case AdvertisementEnum::DAILY:
                        $advertisment->start = now();
                        $advertisment->end = now()->copy()->addDay();
                        $advertisment->save();
                        break;
                    case AdvertisementEnum::WEEKLY:
                        $advertisment->start = now();
                        $advertisment->end = now()->copy()->addWeek();
                        $advertisment->save();
                        break;
                    case AdvertisementEnum::MONTHLY:
                        $advertisment->start = now();
                        $advertisment->end = now()->copy()->addMonth();
                        $advertisment->save();
                        break;
                }
            }
        }
    }
}
