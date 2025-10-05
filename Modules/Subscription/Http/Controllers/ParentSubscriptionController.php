<?php

namespace Modules\Subscription\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Subscription\Services\ParentSubscriptionService;
use Modules\Subscription\Transformers\SubscriptionResource;

class ParentSubscriptionController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly ParentSubscriptionService $parentSubscriptionService) {}

    public function index()
    {
        $subscriptions = $this->parentSubscriptionService->index();
        return $this->resourceResponse(SubscriptionResource::collection($subscriptions));
    }
}
