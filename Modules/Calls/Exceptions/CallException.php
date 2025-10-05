<?php

namespace Modules\Calls\Exceptions;

use App\Exceptions\BaseExceptionClass;
use App\Traits\HttpResponse;
use Symfony\Component\HttpFoundation\Response;

class CallException extends BaseExceptionClass
{
    use HttpResponse;

    public static function notParentStudent()
    {
        throw new self(
            translate_word('this_not_parent_student'),
            Response::HTTP_FORBIDDEN,
        );
    }
    public static function alreadyExists()
    {
        throw new self(
            translate_word('call_already_exists'),
            Response::HTTP_FORBIDDEN,
        );
    }
    public static function notFound()
    {
        throw new self(
            translate_error_message('calls', 'not_found'),
            Response::HTTP_FORBIDDEN,
        );
    }
}
