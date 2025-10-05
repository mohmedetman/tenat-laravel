<?php

namespace Modules\Tenant\Exceptions;

use App\Exceptions\BaseExceptionClass;
use Symfony\Component\HttpFoundation\Response;

class TenantException extends BaseExceptionClass
{
    public static function noTenantSet(): self
    {
        return new static(translate_word('no_tenant_set'));
    }

    public static function requestTenantNotExists(): self
    {
        throw new self(
            translate_word('request_tenant_not_exists'),
            Response::HTTP_FORBIDDEN,
        );
    }
}
