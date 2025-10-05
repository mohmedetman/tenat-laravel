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
use Modules\Role\Models\Role;
use Modules\School\Models\School;
use Modules\Tenant\Helpers\TenantHelper;

class StatisticsServices
{
    public function getTotalExternalActivatedSchools()
    {
        return School::query()
            ->whereSchool(status: StatusEnum::ACTIVE, is_external: 1)
            ->count();
    }
    public function getTotalExternalDisActivatedSchools()
    {
        return School::query()
            ->whereSchool(status: StatusEnum::INACTIVE, is_external: 1)
            ->count();
    }
    public function getTotalActivatedSchools()
    {
        return School::query()
            ->whereSchool(status: StatusEnum::ACTIVE, is_external: 0)
            ->count();
    }
    public function getTotalDisActivatedSchools()
    {
        return School::query()
            ->whereSchool(status: StatusEnum::INACTIVE, is_external: 0)
            ->count();
    }
    public function totalContact()
    {
        return ContactUs::count();
    }
    public function getAcceptedAds()
    {
       return Advertisement::query()
           ->where('status',StatusEnum::ACTIVE)
           ->where('tenant_id','=',null)
           ->count();
    }

    public function getRejectedAds(): int
    {
        return Advertisement::query()
            ->where('status',StatusEnum::REJECTED)
            ->where('tenant_id','=',null)
            ->count();
    }
    public function getEmployess(): int
    {
        return User::query()
            ->where('type',UserTypeEnum::ADMIN_EMPLOYEE)
            ->count();
    }
    public function getSupervisor(): int
    {
        return User::query()
            ->where('type',UserTypeEnum::SUPERVISOR)
            ->count();
    }

    public function getRolesCount()
    {
        return Role::count();
    }
    public function getTrafficStatistics(Request $request): array
    {
        $schools_traffic_data = null ;
        TenantHelper::executeForLandlord(function () use ($request,&$schools_traffic_data) {
            $trafficSchoolFilter = new TrafficFilterService(School::query(), 'filter_school');
            $schools_traffic_data = $trafficSchoolFilter->analyze($request);
        });
        return  $schools_traffic_data;
    }

}
