<?php

namespace Modules\Auth\Http\Controllers;

use App\Traits\HttpResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Modules\Auth\Actions\Register\ParentUserRegister;
use Modules\Auth\Http\Requests\Register\ParentUserRegisterRequest;
use Modules\School\Http\Requests\SchoolRegisterRequest;
use Modules\School\Services\SchoolService;

class RegisterController extends Controller
{
    use HttpResponse;

    public function parent(ParentUserRegisterRequest $request, ParentUserRegister $normalUserRegister): JsonResponse
    {
        $normalUserRegister->handle($request->validated());

        return $this->createdResponse(
            message: translate_success_message('user', 'created')
                . ' ' . translate_word('user_verification_sent')
        );
    }
    public function school(SchoolRegisterRequest $request, SchoolService $normalUserRegister): JsonResponse
    {
        $normalUserRegister->register($request->validated());

        return $this->createdResponse(
            message: translate_success_message('school', 'created')
        );
    }
    // public function school(SchoolRegisterRequest $request, SchoolUserRegister $normalUserRegister): JsonResponse
    // {
    //     $normalUserRegister->handle($request->validated());

    //     return $this->createdResponse(
    //         message: translate_success_message('user', 'created')
    //             . ' ' . translate_word('user_verification_sent')
    //     );
    // }
}
