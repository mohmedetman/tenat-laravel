<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\AboutUs\Database\Seeders\AboutUsDatabaseSeeder;
use Modules\FcmNotification\Database\Seeders\NotificationMassageSeeder;
use Modules\Footer\Database\Seeders\FooterDatabaseSeeder;
use Modules\Help\Database\Seeders\HelpDatabaseSeeder;
use Modules\PrivacyPolicy\Database\Seeders\PrivacyPolicyDatabaseSeeder;
use Modules\Tenant\Database\Seeders\LandlordDatabaseSeeder;
use Modules\Tenant\Database\Seeders\TenantDatabaseSeeder;
use Modules\Tenant\Models\TenantModel;
use Modules\Term\Database\Seeders\TermDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        TenantModel::checkCurrent()
            ? $this->call(TenantDatabaseSeeder::class)
            : $this->call(LandlordDatabaseSeeder::class);
        // Common Database Seeders
        $this->call([
            AboutUsDatabaseSeeder::class,
            TermDatabaseSeeder::class,
            PrivacyPolicyDatabaseSeeder::class,
            NotificationMassageSeeder::class,
            HelpDatabaseSeeder::class,
            FooterDatabaseSeeder::class,
        ]);
    }
    private function callTenantsSeeders(): void
    {
        // Institution::create([
        //     'name' => 'Mwasla',
        //     'email' => 'admin@admin.com',
        //     'tenant_id' => 1,
        // ]);

        // AdminInstitutionService::resetCache();
        // $this->call([
        //     SubscriptionDatabaseSeeder::class,
        //     RoleDatabaseSeeder::class,
        //     AuthDatabaseSeeder::class,
        //     SiteManagementSeeder::class,
        //     CarDatabaseSeeder::class,
        //     TripAddressDatabaseSeeder::class,
        // ]);
    }
}
