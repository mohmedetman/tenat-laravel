<?php

namespace Modules\FcmNotification\Http\Controllers;

use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\FcmNotification\Http\Requests\NotifyUserSchoolRequest;
use Modules\FcmNotification\Jobs\NotifyBatchSchoolUsersJob;
use Modules\FcmNotification\Models\BatchNotification;
use Modules\FcmNotification\Services\BatchNotificationService;
use Modules\FcmNotification\Transformers\BatchNotificationResource;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

class AdminSchoolBatchNotificationController extends Controller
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

    public function store(NotifyUserSchoolRequest $request)
    {
        $data = $request->validated();
        BatchNotification::create($data);
        dispatch(new NotifyBatchSchoolUsersJob($data));
        return $this->okResponse(message: 'Notification sent successfully');
    }

    public function destroy(Request $request)
    {
        $ids = $request->input('ids');
        BatchNotification::destroy($ids);
        return $this->okResponse(message: translate_success_message('notification', 'deleted'));

    }
}
