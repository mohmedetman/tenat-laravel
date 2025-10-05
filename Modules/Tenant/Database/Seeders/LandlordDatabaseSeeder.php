<?php

namespace Modules\Tenant\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Advertisement\Database\Seeders\AdvertisementDatabaseSeeder;
use Modules\Auth\Database\Seeders\AuthDatabaseSeeder;
use Modules\Country\Database\Seeders\CountryDatabaseSeeder;
use Modules\Role\Database\Seeders\RoleDatabaseSeeder;
use Modules\School\Database\Seeders\SchoolDatabaseSeeder;

class LandlordDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            RoleDatabaseSeeder::class,
            AuthDatabaseSeeder::class,
            AdvertisementDatabaseSeeder::class,
            CountryDatabaseSeeder::class,
            SchoolDatabaseSeeder::class,
        ]);
    }
}
