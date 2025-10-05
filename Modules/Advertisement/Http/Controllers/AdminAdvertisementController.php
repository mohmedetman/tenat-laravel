<?php

namespace Modules\Advertisement\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Modules\Advertisement\Http\Requests\AdvertisementRequset;
use Modules\Advertisement\Http\Requests\ChangeStatusRequest;
use Modules\Advertisement\Services\AdminAdvertisementService;
use Modules\Advertisement\Transformers\AdvertisementResource;

class AdminAdvertisementController extends Controller
{
    use HttpResponse;
    public function __construct(private readonly AdminAdvertisementService $adminAdvertisementService) {}

    public function index()
    {
        $advertisements = $this->adminAdvertisementService->index();
        return $this->paginatedResponse($advertisements, AdvertisementResource::class);
    }

    public function show($id)
    {
        $advertisement = $this->adminAdvertisementService->show($id);
        return $this->resourceResponse(AdvertisementResource::make($advertisement));
    }

    public function store(AdvertisementRequset $request)
    {
        $this->adminAdvertisementService->store($request->validated());
        return $this->okResponse(message: translate_success_message('advertisement', 'created'));
    }

    public function update(AdvertisementRequset $request, $id)
    {
        $this->adminAdvertisementService->update($request->validated(), $id);
        return $this->okResponse(message: translate_success_message('advertisement', 'updated'));
    }

    public function changeStatus(ChangeStatusRequest $request, $id)
    {
        $this->adminAdvertisementService->changeStatus($request->validated(), $id);
        return $this->okResponse(message: translate_success_message('advertisement', 'updated'));
    }

    public function destroy(Request $request)
    {
        try {
            $this->adminAdvertisementService->destroy($request->input('ids'));
        } catch (\Exception $exception) {
            return $this->errorResponse(message: $exception->getMessage());
        }
        return $this->okResponse(message: translate_success_message('advertisement', 'deleted'));
    }
}
