<?php

namespace Modules\FcmNotification\Http\Controllers;

use App\Models\User;
use App\Traits\HttpResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Auth\Transformers\UserResource;
use Modules\FcmNotification\Http\Requests\NotifyUserRequest;
use Modules\FcmNotification\Jobs\NotifyBatchUsersJob;
use Modules\FcmNotification\Models\BatchNotification;
use Modules\FcmNotification\Services\BatchNotificationService;
use Modules\FcmNotification\Transformers\BatchNotificationResource;
use Modules\Tenant\Helpers\TenantHelper;


class AdminBatchNotificationController extends Controller
{
    public function __construct(private BatchNotificationService $batchNotificationService)
    {

    }
    use HttpResponse;

    public function index(Request $request)
    {
        $batchNotifications = $this->batchNotificationService->index($request);
        return $this->paginatedResponse($batchNotifications, BatchNotificationResource::class);
    }

    public function show($id)
    {
        $batchNotification = BatchNotification::query()
            ->findOrFail($id);
        return $this->resourceResponse(new BatchNotificationResource($batchNotification));
    }

    public function searchUsers()
    {
        $users = User::query()
            ->latest()
            ->whereNotIn('type', [UserTypeEnum::ADMIN, UserTypeEnum::ADMIN_EMPLOYEE])
            ->when(!is_null(request('type')), fn($q) => $q->where('type', request('type')))
            ->searchable(['name', 'email', 'phone'])
            ->select(['id', 'name', 'type'])
            ->paginatedCollection();

        return $this->resourceResponse(UserResource::collection($users->getCollection()));
    }

    public function store(NotifyUserRequest $request)
    {
        $data = $request->validated();
        BatchNotification::create($data);
        dispatch(new NotifyBatchUsersJob($data));
        return $this->okResponse(message: 'Notification sent successfully');
    }

    public function destroy(Request $request)
    {
        $ids = $request->input('ids');
         BatchNotification::destroy($ids);
         return $this->okResponse(message: 'Notification deleted');
    }
}
