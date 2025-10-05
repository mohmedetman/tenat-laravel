<?php

namespace Modules\Term\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Term\Enum\TermEnum;
use Modules\Term\Models\Term;

class TermDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Term::firstOrCreate(
            ['type' => TermEnum::CONDITION],
            [
                'description' => 'This is the description for condition term.',
            ]
        );

        Term::firstOrCreate(
            ['type' => TermEnum::PURCHASE],
            [
                'description' => 'This is the description for purchase term.',
            ]
        );
    }
}
