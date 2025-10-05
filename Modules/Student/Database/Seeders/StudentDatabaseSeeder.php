<?php

namespace Modules\Student\Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Modules\Auth\Enums\GenderEnum;
use Modules\Auth\Enums\UserStatusEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Country\Enums\CountryEnum;
use Modules\Country\Models\Country;
use Modules\ModelParent\Models\ParentStudent;
use Modules\Student\Enums\StudentEnum;
use Modules\Student\Models\Student;
use Modules\Subscription\Models\Subscription;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

class StudentDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $status = UserStatusEnum::getStatus();
        $gender = GenderEnum::getValues();
        $age_stages = StudentEnum::getStages();
        $tenant = TenantModel::current();
        $tenantId = $tenant->id;
        $parents = [] ;
        $students = [];
        $government = [];
        $parent_student = [] ;
        $parent_school_temp = [];
        TenantHelper::executeForLandlord(function () use (&$parents, &$government ) {
            $parents = User::where('type', UserTypeEnum::PARENT)->pluck('id')->toArray();
            $government = Country::where('type',CountryEnum::GOVERNATE)->pluck('id')->toArray();

        });
        for ($i = 0; $i < 10; $i++) {
            $parent_id = array_rand($parents);
            $students [$i] = [
                'name' => fake()->name(),
                'user_id' => $parents[$parent_id],
                'school_id' => $tenant->school->id,
                'status' => $status[array_rand($status)],
                'gender' => $gender[array_rand($gender)],
                'birth_date' => fake()->date(),
                'age_stage' => $age_stages[array_rand($age_stages)],
                'address' => fake()->address(),
                'building_number' => fake()->buildingNumber(),
                'floor' => rand(1, 10),
                'government' => $government[array_rand($government)],
                'is_external' => 1
            ];
            $parent_student [] = [
               'student_id' => $i,
               'user_id' => $parents[$parent_id],
                'tenant_id' => $tenant->id,
                'status' => 1,
                'package_subscription_id' => rand(1, 10),
                'school_id' => $tenant->school->id ,

            ];
            $parent_school_temp[$parents[$parent_id]] = [
                'school_id' => $tenant->school->id,
                'user_id' => $parents[$parent_id],
            ];
        }
        TenantHelper::execute($tenantId, function () use (&$students , &$package_subscription) {
            Student::insert($students);
        });
        $parent_school = array_values($parent_school_temp);

        TenantHelper::executeForLandlord(function () use (&$parent_student, &$parent_school) {
            ParentStudent::insert($parent_student);
            \DB::connection('landlord')->table('parent_school')->insert($parent_school);
        });
        $tenant->makeCurrent();
    }
}
