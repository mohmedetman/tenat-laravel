<?php

namespace Modules\School\Helpers;

use App\Helpers\BaseExceptionHelper;
use Illuminate\Foundation\Configuration\Exceptions;
use Modules\School\Exceptions\SchoolException;

class SchoolExceptionHelper extends BaseExceptionHelper
{
    public static function handle(Exceptions $exceptions)
    {
        $exceptions->renderable(fn(SchoolException $e) => self::generalErrorResponse($e));
    }
}
