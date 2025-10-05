<?php

namespace Modules\Supervisor\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Auth\Transformers\UserResource;
use Modules\Supervisor\Http\Requests\SupervisorRequest;
use Modules\Supervisor\Services\AdminSupervisorService;

class AdminSupervisorController extends Controller
{
   use HttpResponse;
    public function __construct(private readonly AdminSupervisorService $supervisorService) {}

    public function index()
    {
        $supervisors = $this->supervisorService->index();
        return $this->paginatedResponse($supervisors, UserResource::class);
    }

    public function show($id)
    {
        $supervisor = $this->supervisorService->show($id);
        return $this->resourceResponse(UserResource::make($supervisor));
    }

    public function store(SupervisorRequest $request)
    {
        $supervisor = $this->supervisorService->store($request->validated());
        return $this->resourceResponse(UserResource::make($supervisor), message: translate_success_message('supervisor', 'created'));
    }

    public function update(SupervisorRequest $request, $id)
    {
        $this->supervisorService->update($request->validated(), $id);
        return $this->okResponse(message: translate_success_message('supervisor', 'updated'));
    }

    public function destroy()
    {
        try {
            $this->supervisorService->destroy(request()->input('ids'));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
        return $this->okResponse(message: translate_success_message('supervisor', 'deleted'));
    }

    public function changeStatus($id)
    {
        $this->supervisorService->changeStatus($id);
        return $this->okResponse(message: translate_success_message('supervisor', 'updated'));
    }
}
