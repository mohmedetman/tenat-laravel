<?php

namespace Modules\Employee\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Auth\Transformers\UserResource;
use Modules\Employee\Http\Requests\EmployeeRequest;
use Modules\Employee\Http\Requests\UpdateStatusRequest;
use Modules\Employee\Services\AdminEmployeeDashboardService;

class AdminEmployeeController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly AdminEmployeeDashboardService $adminEmployeeDashboardService) {}

    public function index()
    {
        return $this->paginatedResponse($this->adminEmployeeDashboardService->index(), UserResource::class);
    }
    public function show(int $id)
    {
        return $this->resourceResponse(UserResource::make($this->adminEmployeeDashboardService->show($id)));
    }
    public function store(EmployeeRequest $request)
    {
        $this->adminEmployeeDashboardService->store($request->validated());
        return $this->createdResponse(message: translate_success_message('employee', 'created'));
    }
    public function update(EmployeeRequest $request, $id)
    {
        $this->adminEmployeeDashboardService->update($request->validated(), $id);
        return $this->okResponse(message: translate_success_message('employee', 'updated'));
    }
    public function destroy()
    {
        try {
            $this->adminEmployeeDashboardService->delete(request()->input('ids'));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
        return $this->okResponse(message: translate_success_message('employee', 'deleted'));
    }
    public function changeStatus(UpdateStatusRequest $request, $id)
    {
        $this->adminEmployeeDashboardService->changeStatus($request->validated(), $id);
        return $this->okResponse(message: translate_success_message('employee', 'updated'));
    }
}
