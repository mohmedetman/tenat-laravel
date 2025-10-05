<?php

namespace Modules\AboutUs\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\AboutUs\Models\AboutUs;

class AboutUsDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AboutUs::create([
            'title' => "welcome",
            'description' => 'Favorites page',
            'link' => '#',
        ]);
    }
}
