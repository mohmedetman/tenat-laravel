<?php

namespace Modules\SmsMessage\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\SmsMessage\Enums\SmsMessageTypeEnum;
use Modules\SmsMessage\Http\Requests\SmsMessageRequest;
use Modules\SmsMessage\Services\SmsMessageService;

class SmsMessageController extends Controller
{
    use HttpResponse;
    public function __construct(private readonly SmsMessageService $smsMessageService){}
    public function store(SmsMessageRequest $request, $type)
    {
        $this->smsMessageService->store($request->validated(),$type);
    }
}
