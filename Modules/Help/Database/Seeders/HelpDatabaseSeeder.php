<?php

namespace Modules\Help\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Help\Models\Help;

class HelpDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Help::create([
            'description' => 'this description for Help',
        ]);
    }
}
