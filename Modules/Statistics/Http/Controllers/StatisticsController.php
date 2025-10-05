<?php

namespace Modules\Statistics\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Modules\Statistics\Services\StatisticsServices;

class StatisticsController extends Controller
{
    use  HttpResponse;

    public function __construct(private StatisticsServices $statisticsServices)
    {

    }

    public function getWithoutTraffic()
    {
        $arr = [
            'total_external_school_activated' => $this->statisticsServices->getTotalExternalActivatedSchools(),
            'total_external_school_disactivated' => $this->statisticsServices->getTotalExternalDisActivatedSchools(),
            'total_school_activated' => $this->statisticsServices->getTotalActivatedSchools(),
            'total_school_disactivated' => $this->statisticsServices->getTotalDisActivatedSchools(),
            'total_contact' => $this->statisticsServices->totalContact(),
            'accepted_ads' => $this->statisticsServices->getAcceptedAds(),
            'rejected_ads' => $this->statisticsServices->getRejectedAds(),
            'get_sub_employess' => $this->statisticsServices->getEmployess(),
            'get_supervisor' => $this->statisticsServices->getSupervisor(),
            'total_roles' => $this->statisticsServices->getRolesCount(),
        ];
        return $this->resourceResponse($arr);
    }

    public function getWithTraffic(Request $request)
    {
        $arr = [
            'total_external_school_activated' => $this->statisticsServices->getTotalExternalActivatedSchools(),
            'total_external_school_disactivated' => $this->statisticsServices->getTotalExternalDisActivatedSchools(),
            'total_school_activated' => $this->statisticsServices->getTotalActivatedSchools(),
            'total_school_disactivated' => $this->statisticsServices->getTotalDisActivatedSchools(),
            'total_contact' => $this->statisticsServices->totalContact(),
            'accepted_ads' => $this->statisticsServices->getAcceptedAds(),
            'rejected_ads' => $this->statisticsServices->getRejectedAds(),
            'get_sub_employess' => $this->statisticsServices->getEmployess(),
            'get_supervisor' => $this->statisticsServices->getSupervisor(),
            'total_roles' => $this->statisticsServices->getRolesCount(),
            'school_traffic' => $this->statisticsServices->getTrafficStatistics($request),

        ];
        return $this->resourceResponse($arr);
    }
}
