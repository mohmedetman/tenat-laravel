<?php

namespace Modules\School\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Country\Enums\CountryEnum;
use Modules\Country\Models\Country;
use Modules\Map\Helpers\PointHelper;
use Modules\School\Enums\CurriculumTypeEnum;
use Modules\School\Enums\EducationLevelEnum;
use Modules\School\Enums\SchoolTypeEnum;
use Modules\School\Models\School;
use Modules\Tenant\Services\TenantService;

class SchoolDatabaseSeeder extends Seeder
{
    public function __construct(
        private TenantService $tenantService,
    ) {}
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $government = Country::where('type', CountryEnum::GOVERNATE)->first();
        $city = Country::where('type', CountryEnum::CITY)->first();
        $school = School::create([
            'offcial_name' => 'bahgat',
            'name' => 'bahgat', // school name will be domain name used in logging in
            'email' => fake()->email, // logging in email
            'password' => Hash::make('password'), // logging in password
            'type' => SchoolTypeEnum::getAvailable()[array_rand(SchoolTypeEnum::getAvailable())], // school type (private, international, government, languages)
            'education_level' => [EducationLevelEnum::getAvailable()[array_rand(EducationLevelEnum::getAvailable())], EducationLevelEnum::getAvailable()[array_rand(EducationLevelEnum::getAvailable())]], // (Kindergarten, Primary, Secondary, Preparatory)
            'curriculum' => CurriculumTypeEnum::getAvailable()[array_rand(CurriculumTypeEnum::getAvailable())], // (American, Egyptian, IGCSE, IB, German)
            'license_number' => fake()->unique()->numerify('##########'), // school license number
            'admin_name' => fake()->name, // contact person
            'admin_email' => fake()->email, // contact email
            'admin_phone' => fake()->phoneNumber, // contact phone
            'number_of_students' => fake()->numberBetween(100, 1000), // number of students
            'number_of_teachers' => fake()->numberBetween(10, 100), // number of teachers
            'address' => fake()->address, // school address
            'government' => $government->id, // school government
            'city' => $city->id, // school city
            'is_external' => true,
            'location_title' => fake()->address,
            'location' => PointHelper::rawPoint(fake()->latitude(), fake()->longitude()),
        ]);

        $this->createTenant($school);
    }

    private function createTenant($school)
    {
        $tenant = $this->tenantService->createTenant([
            'name' => $school->name,
        ]);
        $school->tenant_id = $tenant->id;
        $tenant->save();
        info('Landlord tenant created: ' . $tenant->name);
    }
}
