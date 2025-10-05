<?php

namespace Modules\Student\Services;

use App\Enums\StatusEnum;
use App\Helpers\MediaHelper;
use App\Helpers\ResourceHelper;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\FcmNotification;
use Modules\ModelParent\Models\ParentStudent;
use Modules\ModelParent\Models\ShadowParent;
use Modules\School\Exceptions\SchoolException;
use Modules\School\Models\School;
use Modules\Student\Enums\StudentEnum;
use Modules\Student\Models\Student;
use Modules\Subscription\Helpers\SubscribeHelper;
use Modules\Tenant\Exceptions\TenantException;
use Modules\Tenant\Helpers\TenantHelper;

class StudentService
{
    public function index()
    {
        $parent = Auth::user();
        // Get All Parent Students from landlord With Tenant ID
        $parent_students = TenantHelper::getLandlordConnection()->table('parent_student')
            ->where('user_id', $parent->id)
            ->pluck('tenant_id', 'student_id')
            ->toArray();
        $student_ids = array_keys($parent_students);
        // Group Students by Tenant ID
        $student_grouped = array_reduce(
            $student_ids,
            function ($result, $student_id) use ($parent_students) {
                $tenant_id = $parent_students[$student_id];
                $result[$tenant_id][] = $student_id;
                return $result;
            },
            []
        );
        // Select Tenant and Get Students in tenant database
        $allStudents = collect();
        foreach ($student_grouped as $tenant_id => $student_ids) {
            $students = TenantHelper::executeForTnant($tenant_id, function () use ($student_ids) {
                return Student::whereIntegerInRaw('id', $student_ids)->showDetailsByParent()->get();
            });
            $allStudents = $allStudents->merge($students);
        }
        return $allStudents;
    }

    public function show($id)
    {
        $parent = Auth::user();
        // Get Student Tenant ID from landlord
        $tenant_id = TenantHelper::getLandlordConnection()->table('parent_student')
            ->where('user_id', $parent->id)
            ->where('student_id', $id)
            ->value('tenant_id');

        if (!$tenant_id) {
            abort(404, translate_error_message('student', 'not_found'));
        }
        // Select Tenant and Get Student in tenant database
        return TenantHelper::executeForTnant($tenant_id, function () use ($id) {
            return Student::showDetailsByParent()->findOrFail($id);
        });
    }

    public function store(array $data)
    {
        $schools = School::where('status', StatusEnum::ACTIVE)->pluck('tenant_id', 'id')->toArray();
        if (empty($schools)) {
            SchoolException::schoolsNotFound();
        }
        $parent = Auth::user();
        $studentData = $this->prepareStudentData($data, $parent);
        // Select Tenant and Create Student in tenant database
        foreach ($studentData as $student) {
            $created_students[] = TenantHelper::execute($schools[$student['school_id']], function () use ($student, $schools) {
                $student_created = Student::create($student);
                MediaHelper::uploadMedia($student_created, $student['avatar'] ?? null, StudentEnum::AVATAR);
                MediaHelper::uploadMedia($student_created, $student['record'] ?? null, StudentEnum::RECORD);
                $this->notify($student_created, $schools[$student['school_id']]);
                return $student_created;
            });
        }
        // Sync to data to parent_student table in landlord
        $this->syncToParentStudentTable($created_students, $parent);
        // Sync Parent in Shadow Parent Table in tenant database
        $this->syncToShadowParentTable($created_students, $parent);
    }

    public function update(array $data, $id)
    {
        $schools = School::where('status', StatusEnum::ACTIVE)->pluck('tenant_id', 'id')->toArray();
        if (empty($schools)) {
            SchoolException::schoolsNotFound();
        }
        // Select Tenant and Update Student in tenant database
        TenantHelper::execute($schools[$data['school_id']], function () use ($data, $id) {
            $student = Student::findOrFail($id);
            MediaHelper::uploadMedia($student, $data['avatar'] ?? null, StudentEnum::AVATAR);
            MediaHelper::uploadMedia($student, $data['record'] ?? null, StudentEnum::RECORD);
            unset($data['avatar'], $data['record'], $data['school_id']);
            $student->update($data);
        });
    }

    private function prepareStudentData(array $data, $parent): array
    {
        foreach ($data as $key => $value) {
            foreach ($value as $index => $item) {
                $studentData[$index]['user_id'] = $parent->id;
                $studentData[$index]['is_external'] = true;
                $studentData[$index][$key] = $item;
            }
        }
        return $studentData ?? [];
    }

    private function syncToParentStudentTable($created_students, $parent)
    {
        collect($created_students)->each(function ($student) use ($parent) {
            TenantHelper::getLandlordConnection()->transaction(function () use ($student, $parent) {
                $created_parent_student = ParentStudent::create([
                    'user_id' => $parent->id,
                    'student_id' => $student->id,
                    'tenant_id' => $student['tenant_id'],
                    'school_id' => $student->school_id,
                ]);
                // Sync Parent with School in Parent_School Table in landlord database
                $this->syncParentSchool($created_parent_student);
            });
        });
    }

    private function syncToShadowParentTable($created_students, $parent)
    {
        collect($created_students)->each(function ($student) use ($parent) {
            TenantHelper::execute($student['tenant_id'], function () use ($parent) {
                $shadow_parent = ShadowParent::query()->where('landlord_user_id', $parent->id)->exists();
                if (!$shadow_parent) {
                    ShadowParent::create([
                        'landlord_user_id' => $parent->id,
                    ]);
                }
            });
        });
    }

    private function syncParentSchool($parent_student)
    {
        DB::table('parent_school')->updateOrInsert([
            'user_id' => $parent_student->user_id,
            'school_id' => $parent_student->school_id,
        ]);
    }

    public function destroy($id, $school_id)
    {
        $tenant_id = School::select('tenant_id')->findOrFail($school_id)?->tenant_id;
        if (!$tenant_id) {
            TenantException::requestTenantNotExists();
        }
        TenantHelper::execute($tenant_id, function () use ($id, $school_id) {
            $data['student_id'] = $id;
            $data['school_id'] = $school_id;
            $data['user_id'] = Auth::user()->id;
            // Check if student has subscription
            SubscribeHelper::checkValidSubscriptionStatus($data);
            $student = Student::findOrFail($id);
            $student->avatar()->delete();
            $student->record()->delete();
            $student->delete();
            $this->notifyRemoval($student, $school_id);

        });
    }
    private function notify($student, $tenant): void
    {
        $imageUrl = ResourceHelper::getFirstMediaOriginalUrl($student, StudentEnum::AVATAR, defaultImageName:'user.png');
        $school = School::find($tenant);
        TenantHelper::execute($school->tenant_id, function () use (&$student, $imageUrl) {
            $user = User::where('type', UserTypeEnum::ADMIN)->first();
            Notification::send(
                $user,
                new FcmNotification(
                    'child_added_title_school',
                    'child_added_body_school',
                     image : $imageUrl,
                    additionalData: [
                        'id' => strval($student->id),
                        'type' => NotificationTypeEnum::CHILD_ADDED,
                    ],
                    shouldTranslate: [
                        'title' => true,
                        'body' => true,
                    ],
                    translatedAttributes: [
                        'name' => $student->name,
                    ]
                )
            );
        });
    }
    private function notifyRemoval($student, $tenant): void
    {
        $school = School::find($tenant);
        $parent = Auth::user();
        TenantHelper::execute($school->tenant_id, function () use (&$student,&$parent) {
            $user = User::where('type', UserTypeEnum::ADMIN)->first();
            Notification::send(
                $user,
                new FcmNotification(
                    'child_removed_title_school',
                    'child_removed_body_school',
                    additionalData: [
                        'id' => strval($student->id),
                        'type' => NotificationTypeEnum::CHILD_REMOVED,
                    ],
                    shouldTranslate: [
                        'title' => true,
                        'body' => true,
                    ],
                    translatedAttributes: [
                        'name' => $student->name,
                        'parent'=> $parent->name ,
                        'age_stage'=>$student->age_stage,
                    ]
                )
            );
        });
    }
}
