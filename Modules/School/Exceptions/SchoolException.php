<?php
namespace Modules\School\Exceptions;

use App\Exceptions\BaseExceptionClass;
use App\Traits\HttpResponse;
use Symfony\Component\HttpFoundation\Response;

class SchoolException extends BaseExceptionClass
{
    use HttpResponse;

    public static function schoolsNotFound(): self
    {
        throw new self(
            translate_error_message('school', 'not_found'),
            Response::HTTP_NOT_FOUND
        );
    }
}