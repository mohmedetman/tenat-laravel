<?php

namespace Modules\Statistics\Services;

use App\Enums\StatusEnum;
use App\Models\User;
use App\Services\TrafficFilterService;
use Illuminate\Http\Request;
use Modules\Advertisement\Models\Advertisement;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\ContactUs\Models\ContactUs;
use Modules\ModelParent\Models\ParentSchool;
use Modules\ModelParent\Models\ParentStudent;
use Modules\Role\Models\Role;
use Modules\Student\Models\Student;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

class SchoolStatisticsServices
{
    public function getParents(): array
    {
        $tenant = TenantModel::current();
        $school_id = $tenant->school->id;

        $active_external_parents = 0;
        $inactive_external_parents = 0;
        $active_internal_parents = 0;
        $inactive_internal_parents = 0;

        TenantHelper::executeForLandlord(function () use (
            $school_id,
            &$active_external_parents,
            &$inactive_external_parents,
            &$active_internal_parents,
            &$inactive_internal_parents
        ) {
            $active_external_parents = ParentSchool::query()
                ->where('school_id', $school_id)
                ->withWhereHas('parent', function ($query) {
                    $query->where('status', StatusEnum::ACTIVE)
                        ->whereHas('modelParent', function ($query) {
                            $query->where('is_external', 1);
                        });
                })
                ->count();

            $inactive_external_parents = ParentSchool::query()
                ->where('school_id', $school_id)
                ->withWhereHas('parent', function ($query) {
                    $query->where('status', StatusEnum::INACTIVE)
                        ->whereHas('modelParent', function ($query) {
                            $query->where('is_external', 1);
                        });
                })
                ->count();

            $active_internal_parents = ParentSchool::query()
                ->where('school_id', $school_id)
                ->withWhereHas('parent', function ($query) {
                    $query->where('status', StatusEnum::ACTIVE)
                        ->whereHas('modelParent', function ($query) {
                            $query->where('is_external', 0);
                        });
                })
                ->count();

            $inactive_internal_parents = ParentSchool::query()
                ->where('school_id', $school_id)
                ->withWhereHas('parent', function ($query) {
                    $query->where('status', StatusEnum::INACTIVE)
                        ->whereHas('modelParent', function ($query) {
                            $query->where('is_external', 0);
                        });
                })
                ->count();
        });
        $tenant->makeCurrent();
        return [
            'total_external_activated_parents' => $active_external_parents,
            'total_external_deactivated_parents' => $inactive_external_parents,
            'total_added_activated_parents' => $active_internal_parents,
            'total_added_deactivated_parents' => $inactive_internal_parents,
        ];
    }

    public function getStudents(): array
    {
        $tenant = TenantModel::current();
        $externalStudentsActives = 0;
        $externalStudentsDeactivated = 0;
        $studentsActives = 0;
        $studentsDeactivated = 0;

        TenantHelper::execute($tenant->id, function () use (
            &$externalStudentsActives,
            &$externalStudentsDeactivated,
            &$studentsActives,
            &$studentsDeactivated
        ) {
            $externalStudentsActives = Student::where('is_external', 1)
                ->where('status' , StatusEnum::ACTIVE)
                ->count();

            $externalStudentsDeactivated = Student::where('is_external', 1)
                ->where('status' , StatusEnum::INACTIVE)
                ->count();

            $studentsActives = Student::where('is_external', 0)
                ->where('status' , StatusEnum::ACTIVE)
                ->count();

            $studentsDeactivated = Student::where('is_external', 0)
                ->where('status' , StatusEnum::INACTIVE)
                ->count();

        });
        $tenant->makeCurrent();

        return [
            'total_external_activated_children' => $externalStudentsActives,
            'total_external_deactivated_children' => $externalStudentsDeactivated,

            'total_added_activated_children' => $studentsActives,
            'total_added_deactivated_children' => $studentsDeactivated,
        ];
    }

    public function getContactsUs(): int
    {
        return ContactUs::query()->count();
    }

    public function totalSchoolUsers(): array
    {
        $supervisor = User::where('type', UserTypeEnum::SUPERVISOR)->count();
        $employees = User::where('type', UserTypeEnum::ADMIN_EMPLOYEE)->count();
        return [
            'supervisor' => $supervisor,
            'employees' => $employees,
        ];
    }

    public function totalRoles(): int
    {
        return Role::query()->count();

    }

    public function getAdAccepted()
    {
        $tenant = TenantModel::current();
        return Advertisement::where('status', StatusEnum::ACTIVE)
            ->where('tenant_id',$tenant->id)
            ->count();
    }
    public function getRejectedAds()
    {
        $tenant = TenantModel::current();
        return Advertisement::where('status', StatusEnum::REJECTED)
            ->where('tenant_id',$tenant->id)
            ->count();
    }
    public function getTrafficStatistics(Request $request): array
    {
        $tenant = TenantModel::current();
        $school_id = $tenant->school->id;
        $traficParentData = null;
        $traficStudentData = null;

        TenantHelper::executeForLandlord(function () use ($request, $school_id, &$traficParentData) {
            $parent_school = ParentSchool::where('school_id', $school_id)->pluck('user_id')->toArray();
            $trafficParentFilter = new TrafficFilterService(User::query()->whereIn('id', $parent_school), $request->has('filter_parent')?'filter_parent' : 'filter');
            $traficParentData = $trafficParentFilter->analyze($request);
        });
        $tenant->makeCurrent();
        TenantHelper::execute($tenant->id,function () use ($request, &$traficStudentData) {
            $trafficParentFilter = new TrafficFilterService(Student::query(), $request->has('filter_student')?'filter_student' : 'filter');
            $traficStudentData = $trafficParentFilter->analyze($request);
        });
        return ['parent_traffic' => $traficParentData , 'student_traffic' => $traficStudentData];
    }

}
