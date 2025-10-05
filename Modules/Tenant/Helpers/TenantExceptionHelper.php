<?php

namespace Modules\Tenant\Helpers;

use App\Helpers\BaseExceptionHelper;
use Illuminate\Foundation\Configuration\Exceptions;
use Modules\Tenant\Exceptions\TenantException;
use Spatie\Multitenancy\Exceptions\NoCurrentTenant;
use Symfony\Component\HttpFoundation\Response;

class TenantExceptionHelper extends BaseExceptionHelper
{
    public static function handle(Exceptions $exceptions)
    {
        $exceptions->renderable(fn (TenantException $e) => self::generalErrorResponse($e));
        $exceptions->renderable(fn (NoCurrentTenant $e) => self::generalErrorResponse($e, code: Response::HTTP_BAD_REQUEST, message: translate_word('request_tenant_not_exists')));
    }
}
