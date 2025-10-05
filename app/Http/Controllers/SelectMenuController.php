<?php

namespace App\Http\Controllers;

use App\Enums\StatusEnum;
use App\Helpers\SaudiDataHelper as HelpersSaudiDataHelper;
use App\Models\User;
use App\Traits\HttpResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Enums\AuthEnum;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Auth\Transformers\UserResource;
use Modules\Country\Helpers\CountryHelper;
use Modules\Country\Transformers\CountryResource;
use Modules\ModelParent\Models\ParentStudent;
use Modules\Role\Models\Permission;
use Modules\Role\Models\Role;
use Modules\Role\Transformers\PermissionResource;
use Modules\Role\Transformers\RoleResource;
use Modules\School\Enums\SchoolEnum;
use Modules\School\Models\School;
use Modules\School\Transformers\SchoolResource;
use Modules\Student\Enums\StudentEnum;
use Modules\Student\Models\Student;
use Modules\Student\Transformers\StudentResource;
use Modules\Subscription\Models\Subscription;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;
use Modules\Tenant\Repositories\Contracts\TenantRepositoryInterface;

class SelectMenuController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly TenantRepositoryInterface $tenantRepository) {}

    public function getTenantIdByName($name)
    {
        $tenant = $this->tenantRepository->getAllCached()->filter(fn($tenant) => $tenant->name == $name)->first();
        if (!$tenant) {
            return $this->notFoundResponse(message: translate_error_message('tenant', 'not_found'));
        }
        return $this->resourceResponse(data: ['tenant_id' => $tenant->id]);
    }

    public function getTenantIdBySystemNumber($systemNumber)
    {
        $tenant = $this->tenantRepository->getAllCached()->filter(fn($tenant) => $tenant->system_number == $systemNumber)->first();
        if (!$tenant) {
            return $this->notFoundResponse(message: translate_error_message('tenant', 'not_found'));
        }
        return $this->resourceResponse(data: ['tenant_id' => $tenant->id, 'tenant_name' => $tenant->name]);
    }
    public function saudiGovernates()
    {
        return TenantHelper::executeForLandlord(function () {
            $governates = CountryHelper::getGovernates()->get(['id', 'name']);
            return $this->resourceResponse(CountryResource::collection($governates));
        });
    }
    public function saudiCities($id)
    {
        return TenantHelper::executeForLandlord(function () use ($id) {
            $cities = CountryHelper::getCitiesByGovernate($id)->get(['id', 'name']);
            return $this->resourceResponse(CountryResource::collection($cities));
        });
    }

    public function permissions(): JsonResponse
    {
        $permissions = Permission::query()
            ->latest()
            ->get(['id', 'name']);

        return $this->resourceResponse(PermissionResource::collection($permissions));
    }

    public function roles()
    {
        return $this->resourceResponse(
            RoleResource::collection(
                Role::query()
                    ->latest()
                    ->where('id', '<>', 1)
                    ->get(['id', 'name'])
            )
        );
    }

    public function schools()
    {
        $schools = School::query()->where('status', StatusEnum::ACTIVE)
            ->with('image')
            ->get(['id', 'name']);
        return $this->resourceResponse(SchoolResource::collection($schools));
    }
    public function parentSchools()
    {
        $parent_schools_ids = DB::table('parent_school')
            ->distinct()
            ->where('user_id', Auth::id())
            ->pluck('school_id')
            ->toArray();
        $schools = School::query()->with(SchoolEnum::IMAGE)
            ->where('status', StatusEnum::ACTIVE)
            ->whereIntegerInRaw('id', $parent_schools_ids)
            ->when(request()->has('type'), fn($q) => $q->where('type', request('type')))
            ->when(request()->has('education_level'), fn($q) => $q->whereJsonContains('education_level', request('education_level')))
            ->when(request()->has('curriculum'), fn($q) => $q->where('curriculum', request('curriculum')))
            ->get(['id', 'name', 'type']);
        return $this->resourceResponse(SchoolResource::collection($schools));
    }
    public function parentStudents(School $school_id)
    {
        $tenant_id = $school_id->tenant_id;
        $students = TenantHelper::executeForTnant($tenant_id, function () {
            return Student::query()
                ->with(StudentEnum::AVATAR)
                ->where('user_id', Auth::id())
                ->searchable()
                ->get(['id', 'name']);
        });
        return $this->resourceResponse(StudentResource::collection($students));
    }
    public function schoolParents()
    {
        $school_id = TenantModel::current()->school->id;
        $parents = TenantHelper::executeForLandlord(function () use ( $school_id) {
            $parent_ids = DB::table('parent_school')
                ->where('school_id', $school_id)
                ->distinct()
                ->pluck('user_id');
            return User::query()
                ->whereIntegerInRaw('id', $parent_ids)
                ->with(AuthEnum::AVATAR_RELATIONSHIP_NAME)
                ->searchable()
                ->get(['id', 'name']);
        });
        return $this->resourceResponse(UserResource::collection($parents));
    }
    public function landParents()
    {
        $parents = TenantHelper::executeForLandlord(function () {
            return User::query()
                ->where('type', UserTypeEnum::PARENT)
                ->with(AuthEnum::AVATAR_RELATIONSHIP_NAME)
                ->searchable()
                ->get(['id', 'name']);
        });
        return $this->resourceResponse(UserResource::collection($parents));
    }
    public function children()
    {
        $children = Student::query()
            ->get(['id', 'name']);
        return $this->resourceResponse(data: $children);
    }
    public function packages()
    {
        $packages = Subscription::query()
            ->where('status', StatusEnum::ACTIVE)
            ->get(['id', 'package_name as name']);
        return $this->resourceResponse(data: $packages);
    }

    public function getParentsWithSchool()
    {
        $schoolIds = request()->input('schoolIds');
        $parents = TenantHelper::executeForLandlord(function () use ($schoolIds) {
            $parent_ids = DB::table('parent_school')
                ->when(isset($schoolIds), fn($q) => $q->whereIn('school_id', $schoolIds))
                ->distinct()
                ->pluck('user_id');
            return User::query()
                ->whereIntegerInRaw('id', $parent_ids)
                ->with(AuthEnum::AVATAR_RELATIONSHIP_NAME)
                ->searchable()
                ->get(['id', 'name']);
        });
        return $this->resourceResponse(UserResource::collection($parents));
    }

}
