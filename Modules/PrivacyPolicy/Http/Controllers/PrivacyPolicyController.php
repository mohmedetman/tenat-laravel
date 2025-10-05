<?php

namespace Modules\PrivacyPolicy\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\PrivacyPolicy\Http\Requests\PrivacyPolicyRequest;
use Modules\PrivacyPolicy\Services\PrivacyPolicyService;
use Modules\PrivacyPolicy\Transformers\PrivacyPolicyResource;

class PrivacyPolicyController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly PrivacyPolicyService $privacyPolicyService){}

    public function show()
    {
       $privacy_policy = $this->privacyPolicyService->show();
       return $this->resourceResponse(PrivacyPolicyResource::make($privacy_policy));
    }

    public function update(PrivacyPolicyRequest $request)
    {
        $this->privacyPolicyService->update($request->validated());
        return $this->okResponse(message: translate_success_message('privacy_policy', 'updated'));
    }
}
