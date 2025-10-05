<?php
namespace Modules\Subscription\Exceptions;

use App\Exceptions\BaseExceptionClass;
use App\Traits\HttpResponse;
use Symfony\Component\HttpFoundation\Response;

class SubscriptionException extends BaseExceptionClass
{
    use HttpResponse;

    public static function invalidSubscription(): self
    {
        throw new self(
            translate_word('invalid_subscription'),
            Response::HTTP_UNPROCESSABLE_ENTITY
        );
    }

    public static function validSubscription(): self
    {
        throw new self(
            translate_word('valid_subscription'),
            Response::HTTP_UNPROCESSABLE_ENTITY
        );
    }
}
