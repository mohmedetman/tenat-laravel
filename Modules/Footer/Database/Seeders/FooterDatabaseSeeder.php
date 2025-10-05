<?php

namespace Modules\Footer\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Footer\Models\Footer;

class FooterDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (!Footer::exists()) {
            Footer::create([
                'email' => fake()->email(),
                'linkedIn' => 'https://www.linkedin.com/in/ahmed-mohamed-6b0b6b1a4/',
                'youtube' => 'https://www.youtube.com/@ahmedmohamed',
                'x' => 'https://x.com/ahmedmohamed',
                'facebook' => 'https://www.facebook.com/ahmedmohamed',
                'whatsApp' => 'https://wa.me/201012345678',
                'instagram' => 'https://www.instagram.com/ahmedmohamed',
                'tiktok' => 'https://www.tiktok.com/@ahmedmohamed',
                'snapchat' => 'https://www.snapchat.com/add/ahmedmohamed',
            ]);
        }
    }
}
