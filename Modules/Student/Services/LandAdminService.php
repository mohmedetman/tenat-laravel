<?php

namespace Modules\Student\Services;

use Modules\ModelParent\Models\ParentStudent;
use Modules\Student\Models\Student;
use Modules\Tenant\Helpers\TenantHelper;

class LandAdminService
{
    public function show($id, $school)
    {
        return TenantHelper::executeForTnant($school->tenant_id, function () use ($id) {
            return Student::showDetailsByParent()->withSubscribe()->findOrFail($id);
        });
    }

    public function getStudentsByParentId($id)
    {
        $parents = ParentStudent::with(['tenantModel:id', 'tenantModel.school:id,name,tenant_id'])->where('user_id', $id)->get();
        $tenantsWithStudents = $parents->groupBy('tenant_id')->map(function ($group) {
            return $group->pluck('student_id')->toArray();
        })->toArray();

        $students = [];
        foreach ($tenantsWithStudents as $tenant => $students) {
            $students = TenantHelper::executeForTnant($tenant, function () use ($students) {
                return Student::whereIntegerInRaw('id', $students)
                    ->showDetailsByParent()
                    ->withSubscribe()
                    ->when(request()->has('address'), function ($query) {
                        $query->whereLike('address', '%' . request('address') . '%');
                    })
                    ->get();
            });
        }
        return $students;
    }
}
