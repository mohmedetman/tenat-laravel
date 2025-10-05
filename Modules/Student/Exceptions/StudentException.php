<?php

namespace Modules\Student\Exceptions;

use App\Exceptions\BaseExceptionClass;
use App\Traits\HttpResponse;
use Symfony\Component\HttpFoundation\Response;

class StudentException extends BaseExceptionClass
{
    use HttpResponse;

    /**
     * @throws ConditionException
     */
    public static function hasRenewSubscription(): self
    {
        throw new self(
            translate_word('has_renew_subscription'),
            Response::HTTP_UNPROCESSABLE_ENTITY
        );
    }
    public static function invalidPackageDuration(): self
    {
        throw new self(
            translate_word('invalid_package_duration'),
            Response::HTTP_UNPROCESSABLE_ENTITY
        );
    }

    public static function invalidStatus(): self
    {
        throw new self(
            translate_error_message('student', 'inactive'),
            Response::HTTP_FORBIDDEN
        );
    }
}
