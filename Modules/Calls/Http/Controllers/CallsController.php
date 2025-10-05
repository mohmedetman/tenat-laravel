<?php

namespace Modules\Calls\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Calls\Http\Requests\ChangeCallStatusRequest;
use Modules\Calls\Http\Requests\ParentCallRequest;
use Modules\Calls\Services\CallService;
use Modules\Calls\Transformers\CallResource;

class CallsController extends Controller
{
    use  HttpResponse;
    public function __construct(private readonly CallService $callService){}
    public function changeStatus(ChangeCallStatusRequest $request, $id)
    {
        $this->callService->changeStatus($request->validated(), $id);
        return $this->okResponse(message: translate_success_message('calls', 'updated'));
    }
    public function acceptedCalls()
    {
        return $this->resourceResponse(CallResource::collection($this->callService->acceptedCalls()));
    }
    public function finishedCalls()
    {
        return $this->resourceResponse(CallResource::collection($this->callService->finishedCalls()));
    }
    public function makeCall(ParentCallRequest $request)
    {
        $this->callService->makeCall($request->validated());
        return $this->okResponse(message: translate_success_message('calls', 'created'));
    }
}
