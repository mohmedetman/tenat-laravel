<?php

namespace Modules\FcmNotification\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\FcmNotification\Http\Requests\NotificationMassageRequest;
use Modules\FcmNotification\Services\NotificationMassageService;
use Modules\FcmNotification\Transformers\NotificationMassageResource;

class NotificationMassageController extends Controller
{
    use HttpResponse;
    public function __construct(private NotificationMassageService $massageService)
    {

    }
    public function show()
    {
        $massage = $this->massageService->show();
        return $this->resourceResponse(NotificationMassageResource::make($massage));
    }

    public function update(NotificationMassageRequest $request)
    {
        $this->massageService->update($request->validated());
        return $this->okResponse(message: translate_success_message('notification_massage', 'updated'));
    }
}
