<?php

namespace Modules\Advertisement\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Advertisement\Http\Requests\AdvertisementRequset;
use Modules\Advertisement\Services\ParentAdvertisementService;
use Modules\Advertisement\Transformers\AdvertisementResource;

class ParentAdController extends Controller
{
   use HttpResponse;

   public function __construct(private readonly ParentAdvertisementService $parentAdService) {}

   public function index()
   {
      $advertisements = $this->parentAdService->index();
      return $this->paginatedResponse($advertisements, AdvertisementResource::class);
   }
   public function show($id)
   {
      $advertisement = $this->parentAdService->show($id);
      return $this->resourceResponse(AdvertisementResource::make($advertisement));
   }
   public function store(AdvertisementRequset $request)
   {
      $ad = $this->parentAdService->store($request->validated());
      return $this->okResponse(message: translate_success_message('advertisement', 'created'), data: AdvertisementResource::make($ad));
   }
   public function update(AdvertisementRequset $request, $id)
   {
      $ad = $this->parentAdService->update($request->validated(), $id);
      return $this->okResponse(message: translate_success_message('advertisement', 'updated'), data: AdvertisementResource::make($ad));
   }
   public function destroy()
   {
      $request = request();
      try {
         $this->parentAdService->destroy($request->input('ids'));
      } catch (\Exception $exception) {
         return $this->errorResponse(message: $exception->getMessage());
      }
      return $this->okResponse(message: translate_success_message('advertisement', 'deleted'));
   }
}
