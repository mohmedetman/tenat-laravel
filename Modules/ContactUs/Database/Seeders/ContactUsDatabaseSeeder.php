<?php

namespace Modules\ContactUs\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\ContactUs\Models\ContactUs;
use Faker\Factory as Faker;


class ContactUsDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 0; $i < 10; $i++) {
            ContactUs::create([
                'user_name' => fake()->name(),
                'message' =>fake()->text(),
                'email' => fake()->email(),
                'phone' => fake()->phoneNumber(),
            ]);
        }
    }
}
