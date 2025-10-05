<?php

namespace Modules\Statistics\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Modules\Statistics\Services\SchoolStatisticsServices;

class AdminSchoolStatisticsController extends Controller
{
    use HttpResponse;

    public function __construct(private SchoolStatisticsServices $schoolStatisticsServices)
    {

    }
    public function getWithoutTraffic()
    {
        $studentStats = $this->schoolStatisticsServices->getStudents();
        $contactStats = $this->schoolStatisticsServices->getContactsUs();
        $userStats = $this->schoolStatisticsServices->totalSchoolUsers();
        $totalRoles = $this->schoolStatisticsServices->totalRoles();
        $adsAccepted = $this->schoolStatisticsServices->getAdAccepted();
        $rejectedAds = $this->schoolStatisticsServices->getRejectedAds();
        $parentStats = $this->schoolStatisticsServices->getParents();
        $allStats = [
            'total_roles' => $totalRoles,
            'total_contacts' => $contactStats,
            'total_ads_accepted' => $adsAccepted,
            'total_ads_rejected' => $rejectedAds,
            ...$studentStats,
            ...$userStats,
            ...$parentStats,
        ];
        return $this->resourceResponse($allStats);

    }
    public function getWithTraffic(Request $request )
    {
        $studentStats = $this->schoolStatisticsServices->getStudents();
        $contactStats = $this->schoolStatisticsServices->getContactsUs();
        $userStats = $this->schoolStatisticsServices->totalSchoolUsers();
        $totalRoles = $this->schoolStatisticsServices->totalRoles();
        $adsAccepted = $this->schoolStatisticsServices->getAdAccepted();
        $rejectedAds= $this->schoolStatisticsServices->getRejectedAds();
        $parentStats = $this->schoolStatisticsServices->getParents();
        $traficParentData = $this->schoolStatisticsServices->getTrafficStatistics($request);
        $allStats = [
            'total_roles' => $totalRoles,
            'total_contacts' => $contactStats,
            'total_ads_accepted' => $adsAccepted,
            'total_ads_rejected' => $rejectedAds,
            ...$studentStats,
            ...$userStats,
            ...$parentStats,
            ...$traficParentData,
        ];
        return $this->resourceResponse($allStats);

    }
}
