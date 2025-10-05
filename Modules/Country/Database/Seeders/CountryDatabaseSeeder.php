<?php

namespace Modules\Country\Database\Seeders;

use App\Helpers\SaudiDataHelper;
use Illuminate\Database\Seeder;
use Modules\Country\Models\Country;

class CountryDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (SaudiDataHelper::getSaudiGovernates() as $gov) {
            Country::create($gov);
        }
        foreach (SaudiDataHelper::getSaudiCities() as $city) {
            Country::create($city);
        }
    }
}
