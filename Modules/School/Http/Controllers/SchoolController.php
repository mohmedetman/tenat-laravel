<?php

namespace Modules\School\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\School\Http\Requests\SchoolRegisterRequest;
use Modules\School\Services\SchoolService;

class SchoolController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly SchoolService $schoolService) {}

    public function register(SchoolRegisterRequest $request)
    {
        $school = $this->schoolService->register($request->validated());
        return $this->createdResponse(message: translate_success_message('school', 'created'));
    }
}
