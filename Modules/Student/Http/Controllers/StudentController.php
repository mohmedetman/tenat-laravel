<?php

namespace Modules\Student\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Student\Http\Requests\ParentStudentRequest;
use Modules\Student\Http\Requests\UpdateParentStudentRequest;
use Modules\Student\Services\StudentService;
use Modules\Student\Transformers\StudentResource;

class StudentController extends Controller
{
    use HttpResponse;
    public function __construct(private readonly StudentService $studentService) {}

    public function index()
    {
        $students = $this->studentService->index();
        return $this->resourceResponse(StudentResource::collection($students));
    }
    public function show($id)
    {
        $student = $this->studentService->show($id);
        return $this->resourceResponse(StudentResource::make($student));
    }
    public function store(ParentStudentRequest $request)
    {
        $this->studentService->store($request->validated());
        return $this->okResponse(message: translate_success_message('student', 'created'));
    }
    public function update(UpdateParentStudentRequest $request, $id)
    {
        $this->studentService->update($request->validated(), $id);
        return $this->okResponse(message: translate_success_message('student', 'updated'));
    }
    public function destroy($id, $school_id)
    {
        $this->studentService->destroy($id, $school_id);
        return $this->okResponse(message: translate_success_message('student', 'deleted'));
    }
}
