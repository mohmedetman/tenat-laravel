<?php

namespace Modules\FcmNotification\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\FcmNotification\Services\NotificationService;
use Modules\FcmNotification\Transformers\NotificationResource;

class DashboardNotificationController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly NotificationService $notificationService) {}
    public function index()
    {
        return $this->paginatedResponse($this->notificationService->indexDashboard(), NotificationResource::class);
    }

}
