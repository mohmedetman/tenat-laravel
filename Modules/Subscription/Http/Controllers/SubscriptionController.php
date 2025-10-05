<?php

namespace Modules\Subscription\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Subscription\Http\Requests\SubscribeRequest;
use Modules\Subscription\Services\SubscriptionService;
use Modules\Subscription\Transformers\SubscriptionResource;

class SubscriptionController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly SubscriptionService $subscriptionService) {}
    public function assign(SubscribeRequest $request)
    {
        $this->subscriptionService->assign($request->validated());
        return $this->successResponse(translate_success_message('subscription', 'assigned'));
    }
    public function index()
    {
        $subscriptions = $this->subscriptionService->index();
        return $this->paginatedResponse($subscriptions, SubscriptionResource::class);
    }
    public function show($id)
    {
        $subscriptions = $this->subscriptionService->show($id);
        // return $subscriptions;
        return $this->resourceResponse(SubscriptionResource::make($subscriptions));
    }
    public function showOldSubscriptions($studentId)
    {
        $subscriptions = $this->subscriptionService->showOldSubscriptions($studentId);
        return $this->paginatedResponse($subscriptions, SubscriptionResource::class);
    }
}
