<?php

namespace Modules\Pickup\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Pickup\Http\Requests\PickupRequest;
use Modules\Pickup\Services\PickupService;
use Modules\Pickup\Transformers\PickupResource;

class PickupController extends Controller
{
   use HttpResponse;

   public function __construct(private readonly PickupService $pickupService){}

   public function getPickups($school_id)
   {
       $pickups = $this->pickupService->getParentPickup($school_id);
       return $this->paginatedResponse($pickups, PickupResource::class);
   }

   public function store(PickupRequest $request)
   {
       $pickup = $this->pickupService->createPickup($request->validated());
       return $this->resourceResponse(new PickupResource($pickup), message: translate_success_message('calls', 'updated'));
   }
}
