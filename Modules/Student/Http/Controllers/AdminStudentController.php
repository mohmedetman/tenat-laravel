<?php

namespace Modules\Student\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Modules\Student\Http\Requests\StudentSchoolRequest;
use Modules\Student\Services\AdminStudentService;
use Modules\Student\Transformers\StudentResource;

class AdminStudentController extends Controller
{
    use HttpResponse;
    public function __construct(private readonly AdminStudentService $adminStudentService) {}

    public function index()
    {
        $students = $this->adminStudentService->index();
        return $this->paginatedResponse($students, StudentResource::class);
    }
    public function store(StudentSchoolRequest $request)
    {
        $student = $this->adminStudentService->store($request->validated());
        return $this->resourceResponse(StudentResource::make($student));
    }
    public function update(StudentSchoolRequest $request, $id)
    {
        $student = $this->adminStudentService->update($request->validated(), $id);
        return $this->resourceResponse(StudentResource::make($student));
    }
    public function show($id)
    {
        $student = $this->adminStudentService->show($id);
        return $this->resourceResponse(StudentResource::make($student));
    }
    public function showStudentSubscription()
    {
        $students = $this->adminStudentService->showStudentSubscription();
        return $this->paginatedResponse($students, StudentResource::class);
    }
    public function destroy(Request $request)
    {
        try {
            $this->adminStudentService->destroy($request->input('ids'));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
        return $this->okResponse(message: translate_success_message('student', 'deleted'));
    }
    public function getStudentsByParentId($id)
    {
        $students = $this->adminStudentService->getStudentsByParentId($id);
        return $this->resourceResponse(StudentResource::collection($students));
    }

    public function changeStatus($id)
    {
        $student = $this->adminStudentService->changeStatus($id);
        return $this->okResponse(message: translate_success_message('student', 'updated'));
    }
}
