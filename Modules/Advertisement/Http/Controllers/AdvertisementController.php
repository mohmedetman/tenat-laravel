<?php

namespace Modules\Advertisement\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Advertisement\Services\AdvertisementService;
use Modules\Advertisement\Transformers\AdvertisementResource;

class AdvertisementController extends Controller
{
   use HttpResponse;

   public function __construct(private readonly AdvertisementService $advertisementService){}

   public function index()
   {
      $advertisements = $this->advertisementService->index();
      return $this->paginatedResponse($advertisements, AdvertisementResource::class);
   }

   public function show($id)
   {
      return $this->resourceResponse(AdvertisementResource::make($this->advertisementService->show($id)));
   }
}
