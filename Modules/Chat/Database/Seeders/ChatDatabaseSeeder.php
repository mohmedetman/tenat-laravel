<?php

namespace Modules\Chat\Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Modules\Chat\Entities\Message;

class ChatDatabaseSeeder extends Seeder
{
    public static int $recordCount = 0;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        for ($i = 0; $i < static::$recordCount; $i++) {
            Message::create([
                'from_user_id' => fake()->numberBetween(1, UserSeeder::$recordCount),
                'to_user_id' => fake()->numberBetween(1, UserSeeder::$recordCount),
                'body' => fake()->text(),
                'seen' => fake()->boolean(),
            ]);
        }
    }
}
