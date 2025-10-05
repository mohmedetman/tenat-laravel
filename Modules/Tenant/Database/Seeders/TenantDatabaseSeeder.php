<?php

namespace Modules\Tenant\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Auth\Database\Seeders\AuthDatabaseSeeder;
use Modules\Role\Database\Seeders\RoleDatabaseSeeder;
use Modules\Student\Database\Seeders\StudentDatabaseSeeder;
use Modules\Subscription\Database\Seeders\SubscriptionDatabaseSeeder;
use Modules\AboutUs\Database\Seeders\AboutUsDatabaseSeeder;
use Modules\FcmNotification\Database\Seeders\NotificationMassageSeeder;
use Modules\Footer\Database\Seeders\FooterDatabaseSeeder;
use Modules\Help\Database\Seeders\HelpDatabaseSeeder;
use Modules\PrivacyPolicy\Database\Seeders\PrivacyPolicyDatabaseSeeder;
use Modules\Term\Database\Seeders\TermDatabaseSeeder;

class TenantDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            RoleDatabaseSeeder::class,
            AuthDatabaseSeeder::class,
            SubscriptionDatabaseSeeder::class,
            StudentDatabaseSeeder::class,
            AboutUsDatabaseSeeder::class,
            TermDatabaseSeeder::class,
            PrivacyPolicyDatabaseSeeder::class,
            NotificationMassageSeeder::class,
            HelpDatabaseSeeder::class,
            FooterDatabaseSeeder::class,
        ]);
    }
}
