<?php

namespace Modules\FcmNotification\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\FcmNotification\Entities\NotificationMassage;

class NotificationMassageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        NotificationMassage::create([
            'massage' => fake()->text(),
        ]);
    }
}
