<?php

namespace Modules\FcmNotification\Http\Controllers;

use App\Traits\HttpResponse;
use Illuminate\Routing\Controller;
use Modules\Auth\Helpers\UserHelper;
use Modules\FcmNotification\Services\NotificationService;
use Modules\FcmNotification\Transformers\NotificationResource;

class AdminNotificationController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly NotificationService $notificationService) {}

    public function index($id)
    {
        $notifications = $this->notificationService->setUser(UserHelper::getUserById($id))->index();

        return $this->paginatedResponse($notifications, NotificationResource::class);
    }
}
