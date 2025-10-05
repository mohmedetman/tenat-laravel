<?php

namespace Modules\Advertisement\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Advertisement\Http\Requests\AdvertisementRequset;
use Modules\Advertisement\Services\SchoolAdvertisementService;
use Modules\Advertisement\Transformers\AdvertisementResource;

class SchoolAdController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly SchoolAdvertisementService $schoolAdService) {}
    public function index()
    {
        $advertisements = $this->schoolAdService->index();
        return $this->paginatedResponse($advertisements, AdvertisementResource::class);
    }
    public function show($id)
    {
        $advertisement = $this->schoolAdService->show($id);
        return $this->resourceResponse(AdvertisementResource::make($advertisement));
    }
    public function store(AdvertisementRequset $request)
    {
        $this->schoolAdService->store($request->validated());
        return $this->okResponse(message: translate_success_message('advertisement', 'created'));
    }
    public function update(AdvertisementRequset $request, $id)
    {
        $this->schoolAdService->update($request->validated(), $id);
        return $this->okResponse(message: translate_success_message('advertisement', 'updated'));
    }
    public function destroy()
    {
        $request = request();
        try {
            $this->schoolAdService->destroy($request->input('ids'));
        } catch (\Exception $exception) {
            return $this->errorResponse(message: $exception->getMessage());
        }
        return $this->okResponse(message: translate_success_message('advertisement', 'deleted'));
    }
}
