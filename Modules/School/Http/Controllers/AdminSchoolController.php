<?php

namespace Modules\School\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\School\Http\Requests\SchoolRegisterRequest;
use Modules\School\Http\Requests\SchoolUpdateRequest;
use Modules\School\Models\School;
use Modules\School\Services\AdminSchoolService;
use Modules\School\Transformers\SchoolResource;

class AdminSchoolController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly AdminSchoolService $schoolService) {}

    public function index()
    {
        return $this->paginatedResponse($this->schoolService->index(), SchoolResource::class);
    }

    public function approveSchool(School $id)
    {
        $result = $this->schoolService->approveSchool($id);
        if ($result === false) {
            return $this->errorResponse(message: translate_error_message('school', 'approved'));
        }
        return $this->successResponse(message: translate_success_message('school', 'approved'));
    }

    public function show($id)
    {
        return $this->resourceResponse(SchoolResource::make($this->schoolService->show($id)));
    }

    public function store(SchoolRegisterRequest $request)
    {
        $this->schoolService->store($request->validated());
        return $this->createdResponse(message: translate_success_message('school', 'created'));
    }

    public function update(SchoolUpdateRequest $request, $id)
    {
        $this->schoolService->update($id, $request->validated());
        return $this->successResponse(message: translate_success_message('school', 'updated'));
    }

    public function destroy($id)
    {
        $this->schoolService->destroy($id);
        return $this->successResponse(message: translate_success_message('school', 'deleted'));
    }

    public function changeStatus(School $id)
    {
        $result = $this->schoolService->changeStatus($id);
        if ($result === false) {
            return $this->errorResponse(message: translate_error_message('school', 'not_found'));
        }
        return $this->successResponse(message: translate_success_message('school', 'updated'));
    }
}
