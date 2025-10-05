<?php

namespace Modules\FcmNotification\Http\Controllers;

use App\Services\LiveImageService;
use App\Traits\HttpResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Modules\FcmNotification\Entities\NotificationModel;
use Modules\FcmNotification\Http\Requests\NotifyUserRequest;
use Modules\FcmNotification\Jobs\NotifyBatchUsersJob;
use Modules\FcmNotification\Services\NotificationService;
use Modules\FcmNotification\Transformers\NotificationResource;

class NotificationController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly NotificationService $notificationService) {}

    public function index()
    {
        $notifications = $this->notificationService->index();
        return $this->paginatedResponse($notifications, NotificationResource::class);
    }

    public function unreadNotificationsCount(): JsonResponse
    {
        return $this->resourceResponse(
            [
                'unreadNotificationsCount' => auth()->user()->unreadNotifications()->count(),
            ]
        );
    }

    public function markOneAsRead(string $notification): JsonResponse
    {
        $this->notificationService->markOneAsRead($notification);

        return $this->okResponse(
            message: translate_success_message('notification', 'read')
        );

    }

    public function markAllAsRead(): JsonResponse
    {
        $this->notificationService->markAllAsRead();

        return $this->okResponse(
            message: translate_success_message('notifications', 'read')
        );
    }

    public function destroyOne(string $notification): JsonResponse
    {
        $this->notificationService->deleteNotification($notification);

        return $this->okResponse(
            message: translate_success_message('notification', 'deleted')
        );
    }

    public function destroyAll(): JsonResponse
    {
        $this->notificationService->deleteAllNotifications();

        return $this->okResponse(
            message: translate_success_message('notifications', 'deleted')
        );
    }

    public function fcmTokenUpdate()
    {
        $fcmToken = request()->input('fcm_token');

        if ($fcmToken) {
            auth()->user()->forceFill(['fcm_token' => $fcmToken])->save();
        }

        return $this->okResponse(message: translate_success_message('profile', 'updated'));
    }

    public function notifyUsers(NotifyUserRequest $request)
    {
        $data = $request->validated();

        if (isset($data['image'])) {
            $data['image'] = (new LiveImageService(auth()->user(), []))->storeNotificationImage($data['image']);
        }

        dispatch(new NotifyBatchUsersJob($data));

        return $this->okResponse(message: 'Notification sent successfully');
    }
}
